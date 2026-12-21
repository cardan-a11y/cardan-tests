<?php
/*
 * Webhook receiver for the outgoing webhooks of Cardan Auditor.
 *
 *   POST /webhook-receiver/              store the request, answer 200 {"ok":true}
 *   GET  /webhook-receiver/?key=...      show the last 100 stored requests
 *   POST /webhook-receiver/ (form: key, action=clear)   empty the log
 *
 * Data and key live next to the web root, never inside it:
 *   ../.cardan-webhook-receiver/requests.jsonl   one JSON object per request, newest last
 *   ../.cardan-webhook-receiver/key              the viewer key (or env WEBHOOK_RECEIVER_KEY)
 * Everything shown in the viewer is untrusted and escaped; the page runs no script and its CSP forbids any.
 */

const WR_KEEP = 100;
const WR_MAX_BODY = 262144; // 256 KB
const WR_MIN_KEY = 32;
const WR_HEADERS = ['Content-Type', 'User-Agent', 'X-Key-Id', 'X-Timestamp', 'X-Nonce', 'X-Signature'];

header_remove('X-Powered-By');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex, nofollow');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer');
header("Content-Security-Policy: default-src 'none'; style-src 'unsafe-inline'; form-action 'self'; frame-ancestors 'none'; base-uri 'none'");

$dir = dirname(__DIR__, 2) . '/.cardan-webhook-receiver';
$log = $dir . '/requests.jsonl';
$method = (string) ($_SERVER['REQUEST_METHOD'] ?? 'GET');

if ($method === 'POST') {
    if (($_POST['action'] ?? null) === 'clear' && wr_key_ok($_POST['key'] ?? null, $dir)) {
        wr_rewrite($log, static fn (array $lines): array => []);
        header('Location: ./?key=' . rawurlencode((string) $_POST['key']), true, 303);
        exit;
    }
    wr_store($dir, $log);
    exit;
}

if ($method === 'GET' || $method === 'HEAD') {
    $key = $_GET['key'] ?? null;
    if (!wr_key_ok($key, $dir)) {
        wr_text(wr_key($dir) === null ? 503 : 403, wr_key($dir) === null
            ? "Webhook-ontvanger: geen sleutel ingesteld.\n"
            : "Webhook-ontvanger. Stuur webhooks met POST. De lijst bekijken kan alleen met de juiste sleutel.\n");
        exit;
    }
    wr_viewer($log, (string) $key);
    exit;
}

header('Allow: POST, GET, HEAD');
wr_text(405, "Methode niet toegestaan.\n");
exit;

/* ------------------------------------------------------------------ */

function wr_text(int $status, string $text): void
{
    http_response_code($status);
    header('Content-Type: text/plain; charset=utf-8');
    echo $text;
}

/** The configured key, or null when none (or a too short one) is set. */
function wr_key(string $dir): ?string
{
    $key = getenv('WEBHOOK_RECEIVER_KEY');
    if (!is_string($key) || $key === '') {
        $key = @file_get_contents($dir . '/key');
    }
    $key = is_string($key) ? trim($key) : '';

    return strlen($key) >= WR_MIN_KEY ? $key : null;
}

function wr_key_ok($given, string $dir): bool
{
    $key = wr_key($dir);
    // Compare hashes so neither the content nor the length of the key leaks through timing.
    return $key !== null && is_string($given) && hash_equals(hash('sha256', $key), hash('sha256', $given));
}

function wr_store(string $dir, string $log): void
{
    if (!is_dir($dir) && !@mkdir($dir, 0700, true)) {
        error_log('webhook-receiver: cannot create ' . $dir);
        wr_json(500, ['ok' => false]);
        return;
    }

    $in = fopen('php://input', 'rb');
    $body = $in === false ? '' : (string) stream_get_contents($in, WR_MAX_BODY + 1);
    $truncated = strlen($body) > WR_MAX_BODY;
    if ($truncated) {
        $body = substr($body, 0, WR_MAX_BODY);
    }

    $headers = [];
    foreach (WR_HEADERS as $name) {
        $server = $name === 'Content-Type' ? 'CONTENT_TYPE' : 'HTTP_' . strtoupper(str_replace('-', '_', $name));
        if (isset($_SERVER[$server])) {
            $headers[$name] = substr((string) $_SERVER[$server], 0, 2048);
        }
    }

    $uri = (string) ($_SERVER['REQUEST_URI'] ?? '/');
    $entry = [
        'time' => gmdate('Y-m-d\TH:i:s\Z'),
        'method' => 'POST',
        'path' => substr($uri, 0, 2048),
        'headers' => $headers,
        'size' => (int) ($_SERVER['CONTENT_LENGTH'] ?? strlen($body)),
        'truncated' => $truncated,
        'body' => $body,
    ];
    $line = json_encode($entry, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    if ($line === false || !wr_rewrite($log, static fn (array $lines): array => array_slice([...$lines, $line], -WR_KEEP))) {
        wr_json(500, ['ok' => false]);
        return;
    }
    wr_json(200, $truncated ? ['ok' => true, 'truncated' => true] : ['ok' => true]);
}

function wr_json(int $status, array $data): void
{
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data), "\n";
}

/** Rewrite the log under an exclusive lock: $change gets the current lines and returns the new ones. */
function wr_rewrite(string $log, callable $change): bool
{
    $fh = @fopen($log, 'c+');
    if ($fh === false) {
        return false;
    }
    flock($fh, LOCK_EX);
    $lines = [];
    while (($line = fgets($fh)) !== false) {
        if (trim($line) !== '') {
            $lines[] = rtrim($line, "\n");
        }
    }
    $lines = $change($lines);
    ftruncate($fh, 0);
    rewind($fh);
    fwrite($fh, $lines === [] ? '' : implode("\n", $lines) . "\n");
    fflush($fh);
    flock($fh, LOCK_UN);
    fclose($fh);
    @chmod($log, 0600);

    return true;
}

/** Newest first. */
function wr_read(string $log): array
{
    $fh = @fopen($log, 'rb');
    if ($fh === false) {
        return [];
    }
    flock($fh, LOCK_SH);
    $entries = [];
    while (($line = fgets($fh)) !== false) {
        $entry = json_decode($line, true);
        if (is_array($entry)) {
            $entries[] = $entry;
        }
    }
    flock($fh, LOCK_UN);
    fclose($fh);

    return array_reverse($entries);
}

function wr_e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
}

function wr_viewer(string $log, string $key): void
{
    $entries = wr_read($log);
    $items = '';
    foreach ($entries as $i => $entry) {
        $body = (string) ($entry['body'] ?? '');
        $json = json_decode($body);
        $pretty = $json === null && trim($body) !== 'null'
            ? $body
            : json_encode($json, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
        $event = is_object($json) && isset($json->event) && is_scalar($json->event) ? ' ' . wr_e($json->event) : '';

        $headers = '';
        foreach ((array) ($entry['headers'] ?? []) as $name => $value) {
            $headers .= '<dt>' . wr_e($name) . '</dt><dd>' . wr_e(is_scalar($value) ? $value : json_encode($value)) . "</dd>\n";
        }
        $note = !empty($entry['truncated']) ? '<p><strong>Body afgekapt op ' . WR_MAX_BODY . ' bytes</strong> (verstuurd: ' . wr_e($entry['size'] ?? '?') . " bytes).</p>\n" : '';

        $items .= "<article>\n<h2>" . ($i + 1) . '. ' . wr_e($entry['time'] ?? '') . $event . "</h2>\n"
            . '<p>' . wr_e($entry['method'] ?? '') . ' ' . wr_e($entry['path'] ?? '') . ', ' . wr_e($entry['size'] ?? '') . " bytes</p>\n"
            . ($headers === '' ? '' : "<dl>\n{$headers}</dl>\n")
            . $note
            . '<pre>' . wr_e($pretty) . "</pre>\n</article>\n";
    }

    http_response_code(200);
    header('Content-Type: text/html; charset=utf-8');
    echo "<!DOCTYPE html>\n<html lang=\"nl\">\n<head>\n<meta charset=\"utf-8\">\n"
        . "<meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">\n"
        . "<meta name=\"robots\" content=\"noindex, nofollow\">\n"
        . "<title>Webhook-ontvanger</title>\n<style>\n"
        . "body{font-family:system-ui,sans-serif;margin:1rem;color:#1a1a1a;background:#fff;line-height:1.5}\n"
        . "article{border-top:1px solid #767676;padding-top:.5rem;margin-top:1rem}\n"
        . "h2{font-size:1.1rem}dl{display:grid;grid-template-columns:max-content 1fr;gap:0 1rem;font-size:.875rem}dt{font-weight:bold}dd{margin:0;word-break:break-all}\n"
        . "pre{background:#f3f3f3;padding:.75rem;overflow:auto;white-space:pre-wrap;word-break:break-all}\n"
        . "button{font:inherit;padding:.4rem .9rem}\n"
        . "</style>\n</head>\n<body>\n<main>\n<h1>Webhook-ontvanger</h1>\n"
        . '<p>De laatste ' . WR_KEEP . " verzoeken, nieuwste eerst. Tijden in UTC.</p>\n"
        . "<form method=\"post\" action=\"./\">\n<input type=\"hidden\" name=\"key\" value=\"" . wr_e($key) . "\">\n"
        . "<button type=\"submit\" name=\"action\" value=\"clear\">Log leegmaken</button>\n</form>\n"
        . ($items === '' ? "<p>Nog geen verzoeken ontvangen.</p>\n" : $items)
        . "</main>\n</body>\n</html>\n";
}
