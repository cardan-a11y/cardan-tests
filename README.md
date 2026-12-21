# Cardan-Tests
Test domain for ACT-rules and other WCAG-tests

ACT test cases are in `/act-rules/{ruleId}/`. The catalogue of rules, cases, and expected outcomes is the W3C ACT Task Force list: https://www.w3.org/WAI/content-assets/wcag-act-rules/testcases.json

Crawler test pages are in `/tests/`. `tests/menu-test.php` covers ACT rule m6b1q3 (menuitem has non-empty accessible name): m1–m3 passed, m4–m6 failed, m7–m12 inapplicable (no outcome).

`tests/alt-attribute.php` covers ACT rule 59796f (image button has non-empty accessible name): a1–a6 passed, a7–a11 failed, a12–a16 inapplicable (no outcome). The button image is `tests/knop.png`.

## Crawler test area (`/crawler-test/`)

Static test pages for the Cardan All-Access crawler on staging. There is no `crawler-test` folder on disk: nginx sends every path that is not a real file to `index.php`, whose first line includes `_crawler/bootstrap.php`. That router serves `/crawler-test/`, `/_crawler-log/` and `/_crawler-admin/` and returns to `index.php` for every other path, so the rest of the site is unchanged. Because every request under `/crawler-test/` (HTML, CSS, PNG, redirects, HEAD) passes through PHP, each one is logged.

- `/crawler-test/redirect/`: links to `to-closed`, `to-denied` and `to-open`, which answer 302 to `/crawler-test/{closed,denied,open}/target.html`. Each target loads its own `pixel.png`. `robots.txt` disallows `/crawler-test/closed/` for CardanAllAccess.
- `/crawler-test/css/`: the HTML never changes; only `style.css` (served with `Cache-Control: no-store`) switches between variants A to E.
- `/crawler-test/stable/1.html` to `3.html`: control pages that never change.
- `/_crawler-log/` (basic auth): the last 500 requests to `/crawler-test/`, newest first, with a button to clear the log. It logs time (UTC), method, path, query, status and user agent only, and keeps 7 days.
- `/_crawler-admin/` (basic auth): choose the active `style.css` variant.

The log and the active variant are stored in `.cardan-crawler-test-data/` next to the web root (fallback: `_crawler/data/`, ignored by git). The basic-auth password is in Zoho Vault; `_crawler/auth.php` holds only its bcrypt hash.

## Crawler rule test pages

Each section's heading states the expected outcome. `id-reference.php`, `lang-code-valid.php` and `lang-code-page-invalid.php`, `lang-switch-script.php`, `script-fits-language.php`, `sensory.php` and `sensory-lang-invalid.php`, `video-tracks.php` and `no-video.php`, `media-autoplay-short.php`. Their files are in `tests/files/`; a missing path under `/tests/files/` answers 404 (handled in `_crawler/bootstrap.php`), so `/tests/files/bestaat-niet.vtt` is missing on purpose.

More crawler rule pages (16-12-2026), headings neutral, expected outcome in a `Verwacht:` paragraph per case: `iframe-no-name-inapplicable.php` (cae760), `live-region-hidden-body.php` and `live-region-visible.php`, `text-list-extra.php`, `script-fits-address.php`, `video-tracks-extra.php` (its `/crawler-test/closed/descriptions.vtt` answers 404 on purpose and is disallowed for the crawler), `links-in-frame.php`.

## Webhook receiver (`/webhook-receiver/`)

Receives the outgoing webhooks of Cardan Auditor so their payloads can be inspected. Webhook URL: `https://test.cardan.com/webhook-receiver/` (with the trailing slash; without it nginx answers a redirect and the POST is lost).

- `POST` stores the request and answers `200 {"ok":true}`. Stored: time (UTC), method, path, the headers Content-Type, User-Agent, X-Key-Id, X-Timestamp, X-Nonce and X-Signature, and the raw body. Bodies over 256 KB are cut off (answer `{"ok":true,"truncated":true}`); only the last 100 requests are kept.
- `GET /webhook-receiver/?key=…` shows the stored requests, newest first, with pretty-printed JSON and a button to clear the log. Without the right key: 403. Without a key set on the server: 503. Other methods: 405. The signature is shown, not verified.
- Data: `~/.cardan-webhook-receiver/requests.jsonl` next to the web root (on the server `/home/ploi/.cardan-webhook-receiver/`, if the site lives in `/home/ploi/test.cardan.com`), never in the web root and never in git.
- Security: everything in the viewer is escaped; the page runs no script and sends `Content-Security-Policy: default-src 'none'`, `nosniff` and `Referrer-Policy: no-referrer`. The key is compared with `hash_equals`.

**Setting the key** (at least 32 characters, never in git). Either, as user `ploi` over SSH (Ploi: server, SSH):

```bash
mkdir -p ~/.cardan-webhook-receiver && chmod 700 ~/.cardan-webhook-receiver && openssl rand -hex 32 > ~/.cardan-webhook-receiver/key && chmod 600 ~/.cardan-webhook-receiver/key && cat ~/.cardan-webhook-receiver/key
```

or set `env[WEBHOOK_RECEIVER_KEY] = …` in the PHP-FPM pool config of the site in Ploi (the env var wins over the file). Store the key in Zoho Vault. To change the key, overwrite the file.

Self-check (local, needs PHP and curl): `tools/webhook-receiver-check.sh`.
