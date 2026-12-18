# Contact Form Builder App

A **single-file, zero-dependency, SMTP-free PHP contact form wizard** (`setup.php`) that builds a hardened, privacy-first contact form bundle in six guided steps—no frameworks, no Composer, no database required, and no mail server credentials sitting on your host.

Pick a delivery option, customize fields with a live sticky preview, optionally add a header, footer, links, and a light/dark theme toggle, then download your ready-to-upload bundle.

---

## Why Use This?

- **Privacy-first by design:** Does **not** record raw visitor IP addresses, emails, user agents, or message text in logs. Rate limiting stores salted SHA-256 hashes only.
- **No SMTP server on your box:** Send messages over HTTPS using **Resend** or **Brevo**, save them to a password-protected **SQLite inbox** (with an optional ping-only Telegram alert), use **Web3Forms** for static sites (like GitHub Pages), or fall back to PHP `mail()`.
- **Edit anytime in `config.php`:** For all PHP modes, `contact.php`, `embed-snippet.php`, and `send.php` read **live from `config.php`** on every request—update text, fields, links, colors, theme defaults, or rate limits without re-running `setup.php`.
- **Two ready-made layouts:** Use standalone **`contact.php`** (framed page with header, footer, navigation links, light/dark toggle, and soft backdrop) or drop bare **`embed-snippet.php`** straight into any existing PHP page on the same site.
- **Eye-catching top toast notifications:** Floating slide-in success/error toasts positioned to clear the header bar, with hover-pause, `Escape` to close, countdown bar (6 s success / 8 s error), and reduced-motion support.
- **Zero-flash dark/light mode:** Optional theme switcher respecting visitor device preference (`system`, `light`, or `dark`) and saved in `localStorage` (not a cookie).

---

## How the 6-Step Wizard Works

1. **Check** — Verifies PHP 8.1+, `mbstring`, `cURL`, `PDO SQLite`, `ZipArchive`, and `mail()`.
2. **Fields** — Add, reorder, or remove up to **15 fields** (`Short text`, `Email address`, `Phone number`, `Long message box`, `Dropdown menu`, `Checkbox`) with a sticky live preview.
3. **Delivery** — Choose Resend API, Brevo API, Web3Forms (static HTML), SQLite + Telegram ping, or legacy PHP `mail()`.
4. **Header & Footer** — Optional standalone header bar, clickable site name, tagline, up to **8 header links** and **8 footer links** (with optional *Open in new tab*), accent color picker, and light/dark theme toggle.
5. **Settings** — Form title, email addresses, `{field}` subject placeholders, success/error messages, redirect URL, blocked words, global hourly/daily send caps, Cloudflare proxy toggle, and optional Cloudflare Turnstile.
6. **Build & Download** — Download a single `contact-form.zip` (when `ZipArchive` is enabled) or copy/download individual files while keeping the `storage/` folder and dotfiles.

> **Local Windows PHP note:** If Step 6 says `ZipArchive is unavailable`, enable `extension=zip` in your `php.ini` (or just use the per-file download buttons).

---

## Quick Start (Safest Method: Run Locally)

1. Put `setup.php` in a temporary folder on your computer.
2. Start PHP's built-in server:
   ```bash
   php -S localhost:8000
   ```
3. Open `http://localhost:8000/setup.php` in your browser and complete the 6 steps.
4. Upload the **generated bundle** (not `setup.php`) to your PHP 8.1+ web host. Keep dotfiles (`.htaccess`) and the `storage/` folder.
5. Verify `/your-path/config.php` and `/your-path/storage/rate.json` both return **`404`**.

### Running on a Live Server Instead?

`setup.php` refuses to run publicly under predictable names (`setup.php`, `index.php`, `install.php`, `wizard.php`, `contact.php`, or names shorter than 12 characters) and locks itself whenever `config.php` already exists.

1. Rename `setup.php` to a random name (at least 12 characters, e.g. `setup-8k3p2x.php`).
2. Complete the wizard and download your bundle.
3. **Delete the renamed setup file immediately** (use the built-in delete button or remove it manually via SFTP/SSH).

---

## Standalone vs. Embed Mode

- **`contact.php`** *(Standalone)* — Full page reading header, footer, links, theme toggle, title, and accent color live from `config.php`. Ships with a strict per-request CSP nonce (**zero `'unsafe-inline'`** in both `script-src` and `style-src` when Turnstile is off).
- **`embed-snippet.php`** *(Bare Form Card)* — Drop into any existing PHP page on the same domain:
  ```php
  <?php
  session_start(); // must run before any HTML output
  // Optional: define $cf_nonce if your page enforces a CSP nonce
  ?>
  <?php include __DIR__ . '/path/to/contact-form/embed-snippet.php'; ?>
  ```
- **Static HTML (`Web3Forms`)** — Generates `index.html`, `embed-snippet.html`, and `contact.css` for hosts without PHP (such as GitHub Pages). Because static HTML has no PHP runtime, values are baked into the HTML and PHP-side defenses (CSRF, signed timer, rate limiting, AJAX toast) cannot run.

---

## Security & Hardening Built In

- **CSRF & session hardening:** Strict session cookies (`HttpOnly`, `SameSite=Strict`, `Secure` on HTTPS) — one strictly necessary `PHPSESSID` cookie only, no tracking cookies.
- **No-cache responses:** `Cache-Control: no-store, private` prevents CDNs from caching per-visitor tokens.
- **Anti-spam without bloat:**
  - Autofill-resistant honeypot (`cf_note_ref`) that returns fake success and logs only the trigger (no content).
  - Single-use HMAC-signed timer bound to the session CSRF token (rejects submissions under 3 s, over 24 h, or replayed tokens).
  - Salted SHA-256 per-IP-hash send limit (**5 / 10 min, 15 / day**).
  - Separate bad-request flood limit (**20 / 10 min**).
  - Global hourly/daily send caps (defaults: `30/hour`, `90/day`) to protect provider quotas.
  - Link cap (`max_urls: 2`), blocked-word filter, field whitelist, and UTF-8/length/type validation.
  - Optional Cloudflare Turnstile.
- **Safe links & email headers:** Header/footer URLs are re-checked at runtime to allow only `https://`, `http://`, or relative `/path`. `From` is locked to your verified domain (`Reply-To` holds the visitor's email), with header-injection stripping and RFC 5322 quoted display names.
- **Best practice:** Move `config.php` and `storage/` outside your public web root and update their paths in `send.php`, `contact.php`, `embed-snippet.php` (and `inbox.php` if using SQLite).

---

## Web Server Deny Rules (Works at Root or Any Subfolder)

An `.htaccess` file and `storage/.htaccess` are included for Apache/LiteSpeed. For **Caddy** or **Nginx**, add these rules:

**Caddy**
```caddy
@cf_private path /config.php */config.php /config.example.php */config.example.php /storage /storage/* */storage */storage/* *.sqlite *.log
respond @cf_private 404
```

**Nginx** *(place above your PHP `location` block)*
```nginx
location ~* (?:^|/)(config(\.example)?\.php|storage(?:/|$)) { return 404; }
location ~* \.(sqlite|log)$ { return 404; }
```

### Cloudflare Reverse Proxy Warning

`config.example.php` leaves `'ip_header' => ''` by default. Enable `'ip_header' => 'HTTP_CF_CONNECTING_IP'` **only** if your origin server restricts ports 80/443 to Cloudflare's IP ranges (firewall or Caddy `remote_ip` matcher) or strips `CF-Connecting-IP` and `X-Forwarded-Proto` from non-Cloudflare requests. Otherwise attackers reaching your origin directly can spoof those headers and bypass per-IP limits.

### Cloudflare Email Routing & Sender Rules

- Cloudflare Email Routing can **receive** mail, not send it. On Cloudflare's free tier, you can only forward mail to a **Cloudflare-verified destination email address**.
- **Resend / Brevo** strictly validate your configured **`from_email`** (not the visitor's email, which goes into `Reply-To`). Use `onboarding@resend.dev` only for testing to your own Resend account email; verify your domain via DNS before going live.
- **SQLite + Telegram:** Messages stay inside `storage/messages.sqlite` (read in password-protected `inbox.php` with brute-force lockout and two-step delete). Telegram sends only `"New message received"` — never the message body.

---

## Live-Editable `config.php` Keys

Edit these anytime in `config.php` without re-running `setup.php`:

- **Form:** `title`, `button`, `subject`, `success`, `error`, `redirect`, `fields`
- **Header & Footer:** `show_header`, `site_name`, `site_url`, `tagline`, `header_links`, `show_footer`, `footer_text`, `footer_links`
- **Theme:** `theme_toggle`, `default_theme` (`system`, `light`, `dark`), `accent` (`#rrggbb`)
- **Limits & Filters:** `global_hourly`, `global_daily`, `max_urls`, `blocked`

---

## Roadmap

- Planned companion: a lightweight, zero-bloat **WordPress plugin** built on the same privacy-first, SMTP-free design.

---

## License

MIT License — free to use, modify, and self-host. See `LICENSE` for details.