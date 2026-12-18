# Contact Form Builder App

**PHP 8.1+** · **Zero Dependencies** · **No SMTP Required** · **Privacy-First** · **[MIT License](LICENSE)**

A **single-file, zero-dependency, SMTP-free PHP contact form wizard** (`setup.php`) that generates a hardened, privacy-first contact form bundle in six guided steps—no frameworks, no Composer, no database required, and no mail server credentials sitting on your host.

Pick a delivery option, build custom fields with a sticky live preview, optionally add a header, footer, navigation links, and a light/dark theme toggle, then download your ready-to-upload bundle.

---

## Why Use This?

- **Privacy-first by design:** Does **not** record raw visitor IP addresses, emails, user agents, or message text in logs. Rate limiting stores salted SHA-256 hashes only.
- **No SMTP server on your host:** Send messages over HTTPS using **Resend** or **Brevo**, save them in a password-protected **SQLite inbox** (with an optional ping-only Telegram alert), use **Web3Forms** for static sites (such as GitHub Pages), or fall back to PHP `mail()`.
- **Edit anytime in `config.php`:** For all PHP modes, `contact.php`, `embed-snippet.php`, and `send.php` read **live from `config.php`** on every request—update text, fields, links, colors, theme defaults, or rate limits without re-running `setup.php`.
- **Two ready-made layouts:** Use standalone **`contact.php`** (framed page with optional header, footer, navigation links, light/dark toggle, and soft backdrop) or drop bare **`embed-snippet.php`** straight into any existing PHP page on the same site.
- **Eye-catching top toast notifications:** Floating slide-in success/error toasts positioned to clear the header bar, with hover-pause, `Escape` to close, countdown bar (6 s success / 8 s error), and reduced-motion support.
- **Zero-flash dark/light mode:** Optional theme switcher respecting visitor device preference (`system`, `light`, or `dark`) and saved in `localStorage` (not a cookie).

---

## Screenshots (6-Step Walkthrough)

### 1. System Check (`localhost` Safety Notice)
![Step 1 — System Check showing PHP version, extension checks, and localhost safety notice](cfba1.jpg)

Checks your PHP version (8.1+ recommended) and required extensions (`mbstring`, `cURL`, `PDO SQLite`, `ZipArchive`, and `mail()`), and displays a green notice when running safely on `localhost`. A red `×` next to `ZipArchive` is common on local Windows PHP—enable `extension=zip` in `php.ini` for one-click `.zip` downloads, or simply download individual files on Step 6.

### 2. Form Fields & Sticky Live Preview
![Step 2 — Form Fields builder with labeled inputs, field type dropdowns, and sticky live preview](cfba2.jpg)

Add, reorder, or remove up to **15 fields** using clearly labeled inputs (`Field label`, `Field type`, `Placeholder text`, `Max characters`), plain-English dropdown types (`Short text`, `Email address`, `Phone number`, `Long message box`, `Dropdown menu`, `Checkbox`), and one-click add buttons (`Name`, `Email`, `Phone`, `Subject`, `Message`, `Custom`). The sticky live preview updates as you edit and includes **Preview success toast** and **Preview error toast** buttons.

### 3. Delivery Options (No Raw SMTP)
![Step 3 — Delivery options including Resend API, Brevo API, Web3Forms, SQLite with Telegram ping, and sendmail](cfba3.jpg)

Choose how messages arrive: **Resend API**, **Brevo API**, **Web3Forms (static HTML)**, **SQLite + Telegram ping**, or legacy **PHP `mail()`**. Raw SMTP is intentionally excluded so no mail daemon or SMTP credentials sit on your server, alongside a built-in tip explaining how Cloudflare Email Routing works for receiving mail.

### 4. Header Bar, Links & Dark Mode Preview
![Step 4 — Header bar builder with clickable site name, header links, and dark mode live preview](cfba4.jpg)

Configure the optional standalone header bar—toggle it on or off, add a site name, optional clickable site URL, short intro tagline, and up to **8 header links** (with reorder, remove, and *Open in new tab* controls). The sticky live preview shows how dark mode looks with the built-in **Light/Dark** toggle pill.

### 5. Footer & Appearance Settings
![Step 4 — Footer text, footer links, accent color picker, and light/dark theme default settings](cfba5.jpg)

Toggle the optional footer, set custom footer copy (default placeholder: `© 2026 My Website · No raw IPs stored · No tracking cookies.`), and add up to **8 footer links**. Below it, customize the **Accent color**, enable or disable the **light/dark theme button**, and choose the default theme (`Match visitor device`, `Light`, or `Dark`).

### 6. Email & Form Settings
![Step 5 — Form title, To and From email fields, Resend sender rule, and subject placeholders](cfba6.jpg)

Customize the form title, recipient (`To`) address, `From` name, verified `From` address, subject template using dynamic `{field}` placeholders (such as `{name}`, `{email}`, `{message}`), and success message. A contextual notice reminds you that Resend and Brevo strictly verify your `From` address while the visitor's email goes into `Reply-To`.

### 7. Spam Protection & Global Send Caps
![Step 5 — Error message, redirect URL, blocked words, global hourly and daily caps, Cloudflare proxy warning, and Turnstile toggle](cfba7.jpg)

Set the error message, optional thank-you redirect URL, submit button label, comma-separated blocked words, and global send caps (defaults: `30/hour`, `90/day`) to protect your email provider quota from spam bursts. Includes an opt-in Cloudflare proxy toggle (with a spoofing warning) and optional Cloudflare Turnstile keys.

### 8. Build & Download Bundle
![Step 6 — Build summary line, live config.php notice, and Build my bundle button](cfba8.jpg)

Review your complete summary line (delivery provider, field count, header/footer link counts, and theme toggle state) along with a reminder that all PHP settings are read live from `config.php`. Click **Build my bundle** to download a ready-to-upload `.zip` archive or copy/save each file individually, plus a one-click button to delete `setup.php` when finished on a live server.

---

## How the 6-Step Wizard Works

1. **Check** — Verifies PHP 8.1+, `mbstring`, `cURL`, `PDO SQLite`, `ZipArchive`, and `mail()`, and confirms whether you are running safely on `localhost`.
2. **Fields** — Add, reorder, or remove up to **15 fields** with a sticky live preview and toast preview buttons.
3. **Delivery** — Choose Resend API, Brevo API, Web3Forms (static HTML), SQLite + Telegram ping, or legacy PHP `mail()`.
4. **Header & Footer** — Optional standalone header bar, clickable site name, tagline, up to **8 header links** and **8 footer links**, accent color picker, and light/dark theme toggle.
5. **Settings** — Form title, email addresses, `{field}` subject placeholders, success/error messages, redirect URL, blocked words, global hourly/daily send caps, Cloudflare proxy toggle, and optional Cloudflare Turnstile.
6. **Build & Download** — Download a single `contact-form.zip` (when `ZipArchive` is enabled) or copy/download individual files while keeping the `storage/` folder and dotfiles.

---

## Repository Contents

- `setup.php` — The complete single-file 6-step Contact Form Builder wizard.
- `README.md` — Documentation and deployment guide.
- `LICENSE` — MIT License.
- `cfba1.jpg`–`cfba8.jpg` — Step-by-step wizard screenshots.

> **Important:** `config.php` and `storage/` are created **by the wizard** when you build and run your form. Never commit them to a public repository.

---

## Quick Start (Safest Method: Run Locally)

1. Download **`setup.php`** from this repository (or clone it):
   ```bash
   git clone [https://github.com/AdminArorA007/Contact-Form-Builder-App.git](https://github.com/AdminArorA007/Contact-Form-Builder-App.git)
   cd Contact-Form-Builder-App
   ```
2. Start PHP's built-in server inside that folder:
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

- **CSRF & session hardening:** Strict session cookies (`HttpOnly`, `SameSite=Strict`, `Secure` on HTTPS)—one strictly necessary `PHPSESSID` cookie only, no tracking cookies.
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
- **SQLite + Telegram:** Messages stay inside `storage/messages.sqlite` (read in password-protected `inbox.php` with brute-force lockout and two-step delete). Telegram sends only `"New message received"`—never the message body.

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
****Live Demo:****
https://it-india.com/apps/contact-form/contact.php

---

## Feedback & Issues

Found a bug or have a suggestion? Open an issue on [GitHub Issues](https://github.com/AdminArorA007/Contact-Form-Builder-App/issues).

---

## License

[MIT License](LICENSE) — free to use, modify, and self-host.
