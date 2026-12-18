# Security Policy

Security and visitor privacy are the top priorities of **Contact Form Builder App**. Because this project is self-hosted and zero-dependency, this document explains how to report vulnerabilities privately and what is considered in or out of scope.

---

## Supported Versions

Only the latest code in the `main` branch and its corresponding release are actively maintained:

| Version | Supported | Notes |
| :--- | :---: | :--- |
| `1.0.x` (latest `main`) | Yes | Current 6-step `setup.php` wizard and its generated bundle (PHP 8.1+) |
| Earlier / modified forks | No | Please test against the latest `setup.php` before reporting |

---

## How to Report a Vulnerability

Please **do not** open a public GitHub issue for security vulnerabilities.

Instead, report privately using **GitHub Private Vulnerability Reporting**:

1. Open [Private Vulnerability Reporting](https://github.com/AdminArorA007/Contact-Form-Builder-App/security/advisories/new).
2. Include:
   - Affected file(s) (`setup.php`, `contact.php`, `embed-snippet.php`, `send.php`, `inbox.php`, etc.).
   - Clear reproduction steps or a minimal proof of concept.
   - Expected behavior vs. actual impact.
   - Your PHP version, web server (Caddy, Nginx, Apache, or `php -S`), and chosen delivery mode.

If you do not see the private advisory form, open a brief public issue **without sensitive details or exploit steps** asking for a private contact channel.

### What to Expect

This is an independent, hobbyist open-source project maintained on a best-effort basis:

- **Acknowledgment:** Within **7 days**.
- **Triage & fix:** Prioritized by real-world impact; fixes are released directly to `setup.php` and documented in the release notes.
- **Disclosure:** Please keep details private until a fix or mitigation is published.

---

## Scope

### In Scope

- Vulnerabilities in **`setup.php`** (local/live gating, CSRF checks, input validation, path handling, ZIP generation, XSS, or code injection).
- Vulnerabilities in the **generated PHP bundle** (`contact.php`, `embed-snippet.php`, `send.php`, `inbox.php`, and `config.php` consumption):
  - XSS, open redirects, unsafe URL schemes, or CSP bypasses (especially when Turnstile is off).
  - CSRF, session-handling flaws, replay bypasses, or honeypot/timer/rate-limit bypasses.
  - Email header injection or unsafe `From` / `Reply-To` handling.
  - Unauthenticated access to `inbox.php`, brute-force lockout bypasses, or SQL injection in SQLite mode.
  - Accidental logging or exposure of raw visitor IP addresses, emails, user agents, or message bodies.

### Out of Scope

- **Exposed setup wizard or config files due to server misconfiguration:** Leaving a renamed `setup*.php` on a live host, committing `config.php` / `storage/`, or omitting deny rules on Caddy/Nginx/Apache.
- **Header spoofing when `ip_header` is misconfigured:** Enabling `'ip_header' => 'HTTP_CF_CONNECTING_IP'` on an origin server that still accepts direct non-Cloudflare traffic without stripping spoofed headers.
- **Static HTML (`Web3Forms`) limitations:** Static hosts have no PHP runtime, so CSRF tokens, signed timers, rate limiting, and server-side validation cannot run.
- **Legacy `mail()` / `sendmail` limitations:** Deliverability, SPF/DKIM/DMARC alignment, or local MTA security.
- **Third-party outages or policies:** Issues originating in Resend, Brevo, Web3Forms, Telegram, or Cloudflare Turnstile.

---

## Deployment Security Checklist

If you self-host the generated contact form, follow these steps before going live:

1. **Run `setup.php` locally when possible** (`php -S localhost:8000`) and upload only the generated bundle.
2. **If run on a live server:** Rename `setup.php` to a random name (12+ characters), complete setup, and **delete it immediately**.
3. **Never commit** `config.php`, `storage/`, `*.sqlite`, or `*.log` to any repository.
4. **Block private paths** on your web server (`.htaccess` is included for Apache/LiteSpeed; Caddy and Nginx rules are in `README.md`) and verify `/your-path/config.php` and `/your-path/storage/rate.json` both return **`404`**.
5. **Preferred hardening:** Move `config.php` and `storage/` outside your public web root and update their paths in `send.php`, `contact.php`, `embed-snippet.php` (and `inbox.php` for SQLite mode).
6. **Keep `'ip_header' => ''`** unless your firewall or reverse proxy restricts origin access to Cloudflare IPs (or strips `CF-Connecting-IP` and `X-Forwarded-Proto` from direct requests).
