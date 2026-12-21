#!/usr/bin/env bash
# Self-check for /webhook-receiver/: runs it with `php -S` in a temp folder and checks it with curl.
# Usage: tools/webhook-receiver-check.sh
set -euo pipefail

src="$(cd "$(dirname "$0")/.." && pwd)/webhook-receiver"
tmp="$(mktemp -d)"
port=8765
key="check-key-0123456789abcdef0123456789"
url="http://127.0.0.1:$port/webhook-receiver/"
mkdir -p "$tmp/site"
cp -R "$src" "$tmp/site/"
# Data and key land in $tmp/.cardan-webhook-receiver, as they would land next to the web root on the server.
mkdir -p "$tmp/.cardan-webhook-receiver"
printf '%s\n' "$key" > "$tmp/.cardan-webhook-receiver/key"

php -S 127.0.0.1:$port -t "$tmp/site" >/dev/null 2>&1 &
pid=$!
trap 'kill $pid 2>/dev/null; rm -rf "$tmp"' EXIT
sleep 1

fail=0
check() { if [ "$2" = "$3" ]; then echo "ok   $1"; else echo "FAIL $1: expected [$3], got [$2]"; fail=1; fi; }
status() { curl -s -o /dev/null -w '%{http_code}' "$@"; }

# 1. A POST is stored and answered with {"ok":true}.
out=$(curl -s -X POST "$url" -H 'Content-Type: application/json' -H 'X-Key-Id: k1' -H 'X-Signature: sig' \
  --data '{"event":"audit.created","name":"Test","data":{"id":1}}')
check "POST answers ok" "$out" '{"ok":true}'
check "POST is stored" "$(wc -l < "$tmp/.cardan-webhook-receiver/requests.jsonl" | tr -d ' ')" "1"

# 2. The viewer refuses without or with a wrong key.
check "GET without key is 403" "$(status "$url")" "403"
check "GET with wrong key is 403" "$(status "$url?key=wrong")" "403"
check "PUT is 405" "$(status -X PUT "$url")" "405"

# 3. With the key the viewer shows the request, headers and pretty-printed JSON.
page=$(curl -s "$url?key=$key")
grep -q 'audit.created' <<<"$page" && check "viewer shows event" ok ok || check "viewer shows event" missing ok
grep -q '<dt>X-Key-Id</dt><dd>k1</dd>' <<<"$page" && check "viewer shows signature headers" ok ok || check "viewer shows signature headers" missing ok
grep -q '    &quot;name&quot;: &quot;Test&quot;' <<<"$page" && check "JSON is pretty-printed" ok ok || check "JSON is pretty-printed" missing ok
curl -sI "$url?key=$key" | grep -qi "content-security-policy: default-src 'none'" && check "CSP header set" ok ok || check "CSP header set" missing ok

# 4. Escaping: markup in body, path, event, headers and a non-JSON body never reaches the page as markup.
curl -s -o /dev/null -X POST "$url?<script>alert(1)</script>" -H 'Content-Type: application/json' \
  -H 'User-Agent: "><img src=x onerror=alert(2)>' --data '{"event":"<svg onload=alert(3)>","x":"</pre><script>alert(4)</script>"}'
curl -s -o /dev/null -X POST "$url" -H 'Content-Type: text/plain' --data '</pre><b>raw</b>'
page=$(curl -s "$url?key=$key")
if grep -Eiq '<script|<img|<svg|<b>raw' <<<"$page"; then check "escaping" "markup found" "none"; else check "escaping" none none; fi

# 5. Limits: body capped at 256 KB, only the last 100 requests kept.
head -c 300000 /dev/zero | tr '\0' 'a' > "$tmp/big"
out=$(curl -s -X POST "$url" -H 'Content-Type: application/json' --data-binary @"$tmp/big")
check "big body is truncated" "$out" '{"ok":true,"truncated":true}'
check "stored body is 262144 bytes" "$(tail -n 1 "$tmp/.cardan-webhook-receiver/requests.jsonl" | php -r 'echo strlen(json_decode(stream_get_contents(STDIN), true)["body"]);')" "262144"
for i in $(seq 1 110); do curl -s -o /dev/null -X POST "$url" --data "{\"n\":$i}"; done
check "only 100 kept" "$(wc -l < "$tmp/.cardan-webhook-receiver/requests.jsonl" | tr -d ' ')" "100"
check "newest kept" "$(tail -n 1 "$tmp/.cardan-webhook-receiver/requests.jsonl" | grep -c '{\\"n\\":110}')" "1"

# 6. Clearing needs the key.
curl -s -o /dev/null -X POST "$url" --data-urlencode "key=wrong" --data "action=clear"
check "clear with wrong key does not clear" "$(wc -l < "$tmp/.cardan-webhook-receiver/requests.jsonl" | tr -d ' ')" "100"
check "clear with key redirects" "$(status -X POST "$url" --data-urlencode "key=$key" --data action=clear)" "303"
check "log is empty" "$(wc -c < "$tmp/.cardan-webhook-receiver/requests.jsonl" | tr -d ' ')" "0"

# 7. Without a key configured the viewer is closed.
rm "$tmp/.cardan-webhook-receiver/key"
check "no key configured is 503" "$(status "$url?key=$key")" "503"

[ $fail = 0 ] && echo "All checks passed." || { echo "Some checks failed."; exit 1; }
