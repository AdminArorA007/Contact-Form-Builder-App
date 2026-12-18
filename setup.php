<?php
declare(strict_types=1);
/* Contact Form Wizard: single-file, zero-dependency, SMTP-free.
   LOCAL (best): php -S localhost:8000  then open http://localhost:8000/setup.php
   LIVE SERVER : 1) Rename this file to a random name (e.g. setup-8k3p2x.php)
                 2) Complete setup and download your bundle
                 3) Delete the setup file immediately when done. */

const WIZ_CSS = 'body{margin:0;background:#f1f5f9;font:18px/1.55 system-ui,-apple-system,"Segoe UI",sans-serif;color:#0f172a}.card{max-width:1160px;margin:4vh auto;background:#fff;padding:2rem;border-radius:16px;box-shadow:0 8px 30px rgba(0,0,0,.08)}.card.s{max-width:560px}h1{margin:0 0 .5rem}h2{margin-top:0}h3{margin:1rem 0 .45rem}label{display:block;font-weight:600;margin:.85rem 0 .2rem;font-size:.95rem}input,select,textarea{font:inherit;font-size:.95rem;width:100%;box-sizing:border-box;padding:.58rem .75rem;border:1px solid #cbd5e1;border-radius:8px;background:#fff;color:#0f172a;font-weight:400}label input,label select,label textarea{margin-top:.25rem}button{font:inherit;font-size:.95rem;font-weight:600;padding:.6rem 1.2rem;border:0;border-radius:8px;background:#2563eb;color:#fff;cursor:pointer;margin:.3rem .3rem .3rem 0}button.b2{background:#e2e8f0;color:#0f172a}button.sm{font-size:.86rem;padding:.35rem .72rem}small{color:#475569;display:block;margin-top:.25rem;font-size:.83rem}.grid{display:grid;gap:1.5rem;grid-template-columns:1.08fr .92fr;align-items:start}@media(max-width:920px){.grid{grid-template-columns:1fr}.card{margin:0;border-radius:0}}.pv-col{position:sticky;top:1rem;align-self:start}@media(max-width:920px){.pv-col{position:static}}.nav{display:flex;justify-content:space-between;margin-top:1.5rem}.steps{display:flex;gap:.45rem;list-style:none;padding:0;flex-wrap:wrap}.steps li{padding:.22rem .78rem;border-radius:99px;background:#e2e8f0;font-size:.83rem;font-weight:600;color:#334155}.steps li.on{background:#2563eb;color:#fff}.note{background:#fef9c3;padding:.75rem 1rem;border-radius:8px;margin:.85rem 0;border-left:4px solid #ca8a04;font-size:.92rem}.note.good{background:#dcfce7;border-left-color:#16a34a}.note.info{background:#dbeafe;border-left-color:#2563eb}.note.warn{background:#fee2e2;border-left-color:#dc2626;color:#991b1b}.warn{color:#b91c1c;font-weight:600}.fld,.lnk{border:1px solid #cbd5e1;border-radius:12px;padding:.8rem;margin:.75rem 0;background:#fff}.fld-grid{display:grid;grid-template-columns:1.3fr 1fr;gap:.65rem .75rem;margin-bottom:.65rem}@media(max-width:540px){.fld-grid{grid-template-columns:1fr}}.fld label,.lnk label{margin:0;font-size:.84rem;color:#334155;font-weight:600}.fld-opts{margin-bottom:.65rem}.grp{border:1px solid #e2e8f0;border-radius:12px;padding:.45rem 1rem 1rem;margin:1rem 0;background:#f8fafc}.grp>h3{margin-top:.35rem}.grp>label.ck{margin-top:1rem}.grp>small{margin-bottom:.25rem}.lnks-head{margin:1.1rem 0 .25rem;font-weight:700;font-size:.92rem;color:#1e293b}.r{display:flex;gap:.5rem;align-items:center;justify-content:space-between;flex-wrap:wrap}.r>*{margin:.15rem 0}label.ck{display:flex;gap:.5rem;align-items:center;font-weight:600;margin:.6rem 0 .2rem;cursor:pointer}label.ck input{width:auto;margin:0}.opt{border:2px solid #e2e8f0;border-radius:10px;padding:.6rem 1rem;margin:.55rem 0}.chk{list-style:none;padding:0}.chk .y{color:#15803d}.chk .n{color:#b91c1c}textarea{font-family:ui-monospace,monospace;font-size:.8rem;resize:vertical}details{margin:.5rem 0;border:1px solid #e2e8f0;border-radius:8px;padding:.4rem .7rem}summary{cursor:pointer;font-weight:600}code{background:#f1f5f9;padding:0 .3rem;border-radius:4px}.hint{font-weight:400;color:#475569;font-size:.85rem}.pv-frame{border:1px solid #e2e8f0;border-radius:14px;overflow:hidden}.pv-btns{margin-top:.65rem}.pv-loading{color:#64748b;font-size:.9rem;padding:.75rem;border:1px dashed #cbd5e1;border-radius:10px}';

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: no-referrer');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex, nofollow');
header("Content-Security-Policy: default-src 'self'; style-src 'unsafe-inline'; script-src 'unsafe-inline'; img-src 'self' data:; frame-ancestors 'none'; form-action 'self'");

ini_set('session.use_strict_mode', '1');
$isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
session_set_cookie_params(['httponly' => true, 'samesite' => 'Strict', 'secure' => $isHttps]);
session_start();
$_SESSION['csrf'] ??= bin2hex(random_bytes(16));
$self = basename(__FILE__);

function h(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
function u8_clean(string $s): string {
    if (preg_match('//u', $s) === 1) return $s;
    if (function_exists('iconv')) { $c = @iconv('UTF-8', 'UTF-8//IGNORE', $s); if (is_string($c)) return $c; }
    if (function_exists('mb_convert_encoding')) return mb_convert_encoding($s, 'UTF-8', 'UTF-8');
    return '';
}
function u8_len(string $s): int { return function_exists('mb_strlen') ? mb_strlen($s, 'UTF-8') : strlen($s); }
function u8_sub(string $s, int $n): string { return function_exists('mb_substr') ? mb_substr($s, 0, $n, 'UTF-8') : substr($s, 0, $n); }
function cf_url_ok(string $u): bool {
    return $u !== ''
        && preg_match('/[\x00-\x1F\x7F]/', $u) === 0
        && !str_contains($u, '\\')
        && preg_match('~^(?:https?://[^\s"\'<>]+|/(?!/)[^\s"\'<>]*)\z~i', $u) === 1;
}
function shell(string $t, string $b): void {
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>' . h($t) . '</title><style>' . WIZ_CSS . '</style></head><body><main class="card s">' . $b . '</main></body></html>';
    exit;
}
function jout(array $a): void {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($a, JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

/* ---------- Gate ---------- */
$local = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)
    && preg_match('/^(localhost|127\.0\.0\.1|\[::1\])(:\d+)?\z/i', (string)($_SERVER['HTTP_HOST'] ?? '')) === 1
    && !array_intersect(array_keys($_SERVER), ['HTTP_X_FORWARDED_FOR', 'HTTP_FORWARDED', 'HTTP_CF_CONNECTING_IP', 'HTTP_X_REAL_IP']);

if (is_file(__DIR__ . '/config.php')) {
    shell('Locked', '<h1>Setup is locked</h1><p>A <code>config.php</code> already exists in this folder. Remove it only if you truly want to run the wizard again, and delete <code>' . h($self) . '</code> when finished.</p>');
}

$badNames = ['setup.php', 'index.php', 'install.php', 'wizard.php', 'contact.php'];
if (!$local && (in_array(strtolower($self), $badNames, true) || preg_match('/^setup[-_]?\d{0,4}\.php\z/i', $self) === 1 || strlen($self) < 12)) {
    shell('Locked', '<h1>Rename required on live servers</h1><p>To stop automated scanners from running setup first, rename <code>' . h($self) . '</code> to a random filename (at least 12 characters with letters and numbers), for example:</p><p><code>setup-8k3p2x.php</code></p><p>Then open that renamed URL, download your files, and delete it immediately.</p><p class="note good"><b>Safest option:</b> run this wizard on your own computer with <code>php -S localhost:8000</code> and upload only the finished bundle.</p>');
}

/* ---------- Validation / normalisation ---------- */
function norm(array $d, ?string &$err): array {
    $err = null;
    $s = fn(string $k, int $n = 200): string => u8_sub(trim((string)(preg_replace('/[\r\n\0]+/', ' ', u8_clean(is_scalar($d[$k] ?? '') ? (string)($d[$k] ?? '') : '')) ?? '')), $n);
    $em = function (string $k) use ($s): string {
        $v = $s($k, 254);
        return filter_var($v, FILTER_VALIDATE_EMAIL) !== false ? $v : '';
    };
    $dl = in_array($d['delivery'] ?? '', ['resend', 'brevo', 'web3forms', 'sqlite', 'sendmail'], true) ? (string)$d['delivery'] : 'resend';
    $ts = !empty($d['ts_on']) && $dl !== 'web3forms';
    $redirRaw = $s('redirect', 500);
    $redir = preg_match('~^https?://[^\s"\'<>]+\z~i', $redirRaw) === 1 ? $redirRaw : '';
    $siteUrlRaw = $s('site_url', 500);
    $siteUrlOk = $siteUrlRaw === '' || cf_url_ok($siteUrlRaw);
    $siteUrl = ($siteUrlRaw !== '' && $siteUrlOk) ? $siteUrlRaw : '';

    $cleanLinks = function (mixed $raw, string $where, ?string &$lErr): array {
        $lErr = null;
        if (!is_array($raw)) return [];
        $out = [];
        foreach (array_slice($raw, 0, 8) as $x) {
            if (!is_array($x)) continue;
            $uRaw = u8_sub(trim((string)(preg_replace('/[\r\n\0]+/', ' ', u8_clean(is_scalar($x['url'] ?? '') ? (string)($x['url'] ?? '') : '')) ?? '')), 500);
            $lbl = u8_sub(trim((string)(preg_replace('/[\r\n\0]+/', ' ', u8_clean(is_scalar($x['label'] ?? '') ? (string)($x['label'] ?? '') : '')) ?? '')), 60);
            if ($uRaw === '') continue; // links with an empty URL are skipped
            if (!cf_url_ok($uRaw)) {
                $lErr = "Invalid {$where} link URL. Use https://, http://, or a relative /path with no spaces.";
                return [];
            }
            if ($lbl === '') {
                $host = (string)(parse_url($uRaw, PHP_URL_HOST) ?? '');
                $lbl = $host !== '' ? $host : 'Link';
            }
            $out[] = ['label' => $lbl, 'url' => $uRaw, 'new_tab' => !empty($x['new_tab'])];
        }
        return $out;
    };

    $hLinkErr = null;
    $fLinkErr = null;
    $headerLinks = $cleanLinks($d['header_links'] ?? [], 'header', $hLinkErr);
    $footerLinks = $cleanLinks($d['footer_links'] ?? [], 'footer', $fLinkErr);

    $defTheme = in_array($d['default_theme'] ?? '', ['system', 'light', 'dark'], true) ? (string)$d['default_theme'] : 'system';
    $accentRaw = is_string($d['accent'] ?? null) ? $d['accent'] : '';
    $accent = preg_match('/^#[0-9a-f]{6}\z/i', $accentRaw) === 1 ? $accentRaw : '#2563eb';
    $fromName = trim((string)(preg_replace('/[<>",;]+/', '', $s('from_name', 60)) ?? '')) ?: 'Website';
    $blocked = array_values(array_filter(array_map('trim', explode(',', $s('blocked', 500))), fn($w) => $w !== ''));
    $gHour = (int)($d['global_hourly'] ?? 30);
    $gDay = (int)($d['global_daily'] ?? 90);
    if ($gHour < 1) $gHour = 30;
    if ($gDay < 1) $gDay = 90;

    $c = [
        'delivery' => $dl,
        'to' => $em('to'),
        'from_email' => $em('from_email'),
        'from_name' => $fromName,
        'title' => $s('title', 80) ?: 'Contact us',
        'button' => $s('button', 40) ?: 'Send message',
        'subject' => $s('subject', 150) ?: 'New contact message',
        'success' => $s('success') ?: 'Thank you! Your message has been sent.',
        'error' => $s('error') ?: 'Sorry, something went wrong. Please try again.',
        'accent' => $accent,
        'redirect' => $redir,
        'show_header' => !empty($d['show_header']),
        'site_name' => $s('site_name', 80),
        'site_url' => $siteUrl,
        'tagline' => $s('tagline', 160),
        'header_links' => $headerLinks,
        'show_footer' => !empty($d['show_footer']),
        'footer_text' => $s('footer_text', 180),
        'footer_links' => $footerLinks,
        'theme_toggle' => !empty($d['theme_toggle']),
        'default_theme' => $defTheme,
        'ip_header' => !empty($d['behind_cf']) ? 'HTTP_CF_CONNECTING_IP' : '',
        'global_hourly' => $gHour,
        'global_daily' => $gDay,
        'max_urls' => 2,
        'blocked' => $blocked,
        'secret' => bin2hex(random_bytes(32)),
        'salt' => bin2hex(random_bytes(16)),
        'resend_key' => $s('resend_key'),
        'brevo_key' => $s('brevo_key'),
        'w3f_key' => $s('w3f_key'),
        'tg_token' => $s('tg_token'),
        'tg_chat' => $s('tg_chat'),
        'turnstile_site' => $ts ? $s('ts_site') : '',
        'turnstile_secret' => $ts ? $s('ts_secret') : '',
        'inbox_hash' => '',
    ];

    $w3fRes = ['access_key', 'subject', 'redirect', 'botcheck', 'from_name', 'replyto', 'ccemail'];
    $f = [];
    $seen = [];
    foreach (array_slice(is_array($d['fields'] ?? null) ? $d['fields'] : [], 0, 15) as $x) {
        if (!is_array($x)) continue;
        $label = u8_sub(trim(u8_clean(is_scalar($x['label'] ?? '') ? (string)($x['label'] ?? '') : '')), 80);
        if ($label === '') continue;
        $slug = trim((string)(preg_replace('/[^a-z0-9]+/', '_', strtolower($label)) ?? ''), '_') ?: 'field';
        if (str_starts_with($slug, 'cf_')) $slug = 'f' . $slug;
        if ($dl === 'web3forms' && in_array($slug, $w3fRes, true)) $slug = 'user_' . $slug;
        $n = $slug;
        $i = 2;
        while (isset($seen[$n])) $n = $slug . '_' . $i++;
        $seen[$n] = 1;
        $t = in_array($x['type'] ?? '', ['text', 'email', 'tel', 'textarea', 'select', 'checkbox'], true) ? (string)$x['type'] : 'text';
        $rawOpts = u8_clean(is_scalar($x['options'] ?? '') ? (string)($x['options'] ?? '') : '');
        $opts = $t === 'select'
            ? array_slice(array_values(array_filter(array_map(fn($o) => u8_sub(trim($o), 80), explode("\n", str_replace("\r", '', $rawOpts))), fn($o) => $o !== '')), 0, 20)
            : [];
        $def = $t === 'textarea' ? 3000 : ($t === 'email' ? 254 : 200);
        $max = (int)($x['max'] ?? 0);
        $f[] = [
            'name' => $n,
            'label' => $label,
            'type' => $t,
            'required' => !empty($x['required']),
            'placeholder' => u8_sub(trim(u8_clean(is_scalar($x['placeholder'] ?? '') ? (string)($x['placeholder'] ?? '') : '')), 100),
            'max' => max(1, min(5000, $max ?: $def)),
            'options' => $opts,
        ];
    }
    $c['fields'] = $f;

    $mailer = in_array($dl, ['resend', 'brevo', 'sendmail'], true);
    $inboxPw = is_string($d['inbox_pw'] ?? null) ? $d['inbox_pw'] : '';
    if (!$f) $err = 'Add at least one field (Fields step).';
    elseif (array_filter($f, fn($x) => $x['type'] === 'select' && !$x['options'])) $err = 'Every dropdown menu needs at least one option (Fields step).';
    elseif (!$siteUrlOk) $err = 'Site name link URL must start with https://, http://, or / with no spaces (Header & Footer step).';
    elseif ($hLinkErr !== null) $err = $hLinkErr . ' (Header & Footer step)';
    elseif ($fLinkErr !== null) $err = $fLinkErr . ' (Header & Footer step)';
    elseif ($redirRaw !== '' && $redir === '') $err = 'Redirect URL must start with http:// or https:// and contain no spaces (Settings step).';
    elseif ($dl !== 'web3forms' && ($gHour > 100000 || $gDay > 1000000)) $err = 'Global send caps are too high (max 100,000/hour and 1,000,000/day).';
    elseif ($dl !== 'web3forms' && $gHour > $gDay) $err = 'Global hourly cap cannot be higher than the global daily cap.';
    elseif ($mailer && !$c['to']) $err = 'Enter a valid "To" email address (Settings step).';
    elseif ($mailer && !$c['from_email']) $err = 'Enter a valid "From" email on your own domain (Settings step).';
    elseif ($dl === 'resend' && $c['resend_key'] === '') $err = 'Enter your Resend API key (Delivery step).';
    elseif ($dl === 'brevo' && $c['brevo_key'] === '') $err = 'Enter your Brevo API key (Delivery step).';
    elseif ($dl === 'web3forms' && $c['w3f_key'] === '') $err = 'Enter your Web3Forms access key (Delivery step).';
    elseif ($dl === 'sqlite' && u8_len($inboxPw) < 10) $err = 'Choose an inbox password of at least 10 characters (Delivery step).';
    elseif ($dl === 'sqlite' && (($c['tg_token'] === '') !== ($c['tg_chat'] === ''))) $err = 'Enter both Telegram bot token and chat ID, or leave both blank.';
    elseif ($dl === 'sqlite' && $c['tg_token'] !== '' && preg_match('/^\d+:[A-Za-z0-9_-]+\z/', $c['tg_token']) !== 1) $err = 'Telegram bot token format looks invalid.';
    elseif ($dl === 'sqlite' && $c['tg_chat'] !== '' && preg_match('/^(-?\d+|@[A-Za-z0-9_]{5,})\z/', $c['tg_chat']) !== 1) $err = 'Telegram chat ID format looks invalid (use numeric ID or @channel).';
    elseif ($ts && (!$c['turnstile_site'] || !$c['turnstile_secret'])) $err = 'Enter both Turnstile keys or turn Turnstile off.';

    if ($dl === 'sqlite' && !$err) $c['inbox_hash'] = password_hash($inboxPw, PASSWORD_DEFAULT);
    return $c;
}

/* ---------- Renderers (shared by live preview and static Web3Forms output) ---------- */
function cf_css(string $accent = '#2563eb'): string {
    $safe = preg_match('/^#[0-9a-f]{6}\z/i', $accent) === 1 ? $accent : '#2563eb';
    return ".cf-page,.cf-scope,.cf-wrap,.cf-toast{--cf-accent:{$safe};--cf-bg:#f1f5f9;--cf-chrome:#ffffff;--cf-card:#ffffff;--cf-text:#0f172a;--cf-muted:#64748b;--cf-border:#e2e8f0;--cf-input-bg:#ffffff;--cf-input-bd:#cbd5e1;--cf-shadow:0 10px 30px rgba(15,23,42,.08);--cf-ok:#16a34a;--cf-ok-bg:#f0fdf4;--cf-err:#dc2626;--cf-err-bg:#fef2f2;--cf-toast-bg:#ffffff;--cf-toast-shadow:0 14px 36px rgba(15,23,42,.18);color-scheme:light}\n"
        . <<<'EOT_X'
:root[data-cf-theme="dark"],.cf-scope[data-cf-theme="dark"],[data-cf-theme="dark"] .cf-wrap,[data-cf-theme="dark"] .cf-toast{--cf-bg:#0b1220;--cf-chrome:#0f172a;--cf-card:#111827;--cf-text:#f1f5f9;--cf-muted:#94a3b8;--cf-border:#1e293b;--cf-input-bg:#0f172a;--cf-input-bd:#334155;--cf-shadow:0 14px 38px rgba(0,0,0,.45);--cf-ok:#22c55e;--cf-ok-bg:#052e16;--cf-err:#f87171;--cf-err-bg:#450a0a;--cf-toast-bg:#1e293b;--cf-toast-shadow:0 18px 42px rgba(0,0,0,.55);color-scheme:dark}
@media (prefers-color-scheme:dark){
  :root[data-cf-theme="system"],.cf-scope[data-cf-theme="system"],[data-cf-theme="system"] .cf-wrap,[data-cf-theme="system"] .cf-toast{--cf-bg:#0b1220;--cf-chrome:#0f172a;--cf-card:#111827;--cf-text:#f1f5f9;--cf-muted:#94a3b8;--cf-border:#1e293b;--cf-input-bg:#0f172a;--cf-input-bd:#334155;--cf-shadow:0 14px 38px rgba(0,0,0,.45);--cf-ok:#22c55e;--cf-ok-bg:#052e16;--cf-err:#f87171;--cf-err-bg:#450a0a;--cf-toast-bg:#1e293b;--cf-toast-shadow:0 18px 42px rgba(0,0,0,.55);color-scheme:dark}
}
.cf-body,.cf-scope{margin:0;background:var(--cf-bg);color:var(--cf-text);font:16px/1.5 system-ui,-apple-system,"Segoe UI",sans-serif;transition:background .2s ease,color .2s ease}
.cf-body{min-height:100vh;display:flex;flex-direction:column}
.cf-scope{display:flex;flex-direction:column}
.cf-header{background:var(--cf-chrome);border-bottom:1px solid var(--cf-border);transition:background .2s ease,border-color .2s ease}
.cf-header-inner,.cf-footer-inner{max-width:52rem;margin:0 auto;padding:.95rem 1.25rem}
.cf-header-row{display:flex;align-items:center;justify-content:space-between;gap:.75rem;flex-wrap:wrap}
.cf-brand{min-width:0;display:flex;flex-direction:column;gap:.15rem}
.cf-site-name,.cf-site-link{font-weight:700;font-size:1.05rem;color:var(--cf-text);text-decoration:none;letter-spacing:-.01em}
.cf-site-link:hover{color:var(--cf-accent)}
.cf-tagline{margin:0;font-size:.9rem;color:var(--cf-muted)}
.cf-header-actions{display:flex;align-items:center;gap:.45rem;flex-wrap:wrap;margin-left:auto}
.cf-topbar-min{max-width:52rem;width:100%;margin:0 auto;padding:1rem 1.25rem 0;display:flex;justify-content:flex-end;box-sizing:border-box}
.cf-nav-link,.cf-theme-btn{display:inline-flex;align-items:center;gap:.4rem;font:inherit;font-size:.875rem;font-weight:600;line-height:1;padding:.5rem .8rem;margin:0;border-radius:999px;border:1px solid var(--cf-input-bd);background:var(--cf-input-bg);color:var(--cf-text);text-decoration:none;cursor:pointer;transition:border-color .15s ease,color .15s ease,background .2s ease}
.cf-nav-link:hover,.cf-theme-btn:hover{border-color:var(--cf-accent);color:var(--cf-accent)}
.cf-nav-link:focus-visible,.cf-theme-btn:focus-visible{outline:3px solid var(--cf-accent);outline-offset:2px}
.cf-ico-sun,.cf-theme-lbl-light{display:none}
.cf-ico-moon,.cf-theme-lbl-dark{display:inline}
:root[data-cf-theme="dark"] .cf-ico-sun,.cf-scope[data-cf-theme="dark"] .cf-ico-sun,:root[data-cf-theme="dark"] .cf-theme-lbl-light,.cf-scope[data-cf-theme="dark"] .cf-theme-lbl-light{display:inline}
:root[data-cf-theme="dark"] .cf-ico-moon,.cf-scope[data-cf-theme="dark"] .cf-ico-moon,:root[data-cf-theme="dark"] .cf-theme-lbl-dark,.cf-scope[data-cf-theme="dark"] .cf-theme-lbl-dark{display:none}
@media (prefers-color-scheme:dark){
  :root[data-cf-theme="system"] .cf-ico-sun,.cf-scope[data-cf-theme="system"] .cf-ico-sun,:root[data-cf-theme="system"] .cf-theme-lbl-light,.cf-scope[data-cf-theme="system"] .cf-theme-lbl-light{display:inline}
  :root[data-cf-theme="system"] .cf-ico-moon,.cf-scope[data-cf-theme="system"] .cf-ico-moon,:root[data-cf-theme="system"] .cf-theme-lbl-dark,.cf-scope[data-cf-theme="system"] .cf-theme-lbl-dark{display:none}
}
.cf-main{flex:1;width:100%;padding:2rem 1rem 2.5rem;box-sizing:border-box}
.cf-scope .cf-main{padding:1.25rem .9rem}
.cf-footer{border-top:1px solid var(--cf-border);background:var(--cf-chrome);margin-top:auto;transition:background .2s ease,border-color .2s ease}
.cf-footer-inner{text-align:center;font-size:.875rem;color:var(--cf-muted)}
.cf-footer-inner p{margin:0}
.cf-footer-links{display:flex;justify-content:center;flex-wrap:wrap;gap:.35rem 1.15rem}
.cf-footer-links.cf-has-text{margin-top:.45rem}
.cf-footer-link{color:var(--cf-muted);text-decoration:none;font-weight:500;transition:color .15s ease}
.cf-footer-link:hover{color:var(--cf-accent);text-decoration:underline}
.cf-footer-link:focus-visible{outline:2px solid var(--cf-accent);outline-offset:2px;border-radius:4px}
.cf-wrap{max-width:36rem;margin:1.5rem auto;padding:1.65rem;font:17px/1.5 system-ui,-apple-system,"Segoe UI",sans-serif;color:var(--cf-text);background:var(--cf-card);border:1px solid var(--cf-border);border-radius:16px;box-shadow:var(--cf-shadow);box-sizing:border-box;position:relative;transition:background .2s ease,border-color .2s ease,color .2s ease}
.cf-main .cf-wrap{margin:0 auto}
.cf-wrap *{box-sizing:border-box}
.cf-title{margin:0 0 1.1rem;font-size:1.5rem;color:var(--cf-text)}
.cf-row{margin-bottom:1rem}
.cf-label{display:block;font-weight:600;margin-bottom:.3rem;color:var(--cf-text)}
.cf-req{color:#dc2626}
.cf-input{width:100%;padding:.65rem .8rem;font:inherit;border:1px solid var(--cf-input-bd);border-radius:8px;background:var(--cf-input-bg);color:var(--cf-text);transition:border-color .15s ease,background .2s ease,color .2s ease}
.cf-input:focus,.cf-btn:focus-visible{outline:3px solid var(--cf-accent);outline-offset:1px}
textarea.cf-input{resize:vertical}
.cf-check{display:flex;gap:.6rem;align-items:center;color:var(--cf-text)}
.cf-check input{width:auto}
.cf-btn{font:inherit;font-weight:600;padding:.72rem 1.45rem;margin:0;border:0;border-radius:8px;background:var(--cf-accent);color:#fff;cursor:pointer;transition:opacity .15s ease,transform .1s ease}
.cf-btn:hover{opacity:.93}
.cf-btn:active{transform:translateY(1px)}
.cf-btn:disabled{opacity:.6;cursor:wait}
.cf-hp{position:absolute!important;left:-9999px;width:1px;height:1px;overflow:hidden}
.cf-toast{position:fixed;top:1.25rem;left:50%;z-index:9999;width:min(30rem,calc(100vw - 2rem));background:var(--cf-toast-bg);color:var(--cf-text);border:1px solid var(--cf-border);border-radius:14px;box-shadow:var(--cf-toast-shadow);overflow:hidden;opacity:0;pointer-events:none;transform:translate(-50%,-24px) scale(.96);transition:transform .34s cubic-bezier(.22,1,.36,1),opacity .26s ease}
.cf-body.cf-has-minbar .cf-toast{top:4.5rem}
.cf-body.cf-has-header .cf-toast{top:5.25rem}
.cf-body.cf-has-header.cf-has-tagline .cf-toast{top:6.5rem}
.cf-toast.is-open{opacity:1;pointer-events:auto;transform:translate(-50%,0) scale(1)}
.cf-toast-inner{display:flex;align-items:center;gap:.85rem;padding:.95rem 1rem .95rem 1.05rem}
.cf-toast-badge{flex:0 0 2.15rem;width:2.15rem;height:2.15rem;border-radius:999px;display:flex;align-items:center;justify-content:center}
.cf-toast-ok .cf-toast-badge{background:var(--cf-ok-bg);color:var(--cf-ok)}
.cf-toast-err .cf-toast-badge{background:var(--cf-err-bg);color:var(--cf-err)}
.cf-toast-ok{border-left:4px solid var(--cf-ok)}
.cf-toast-err{border-left:4px solid var(--cf-err)}
.cf-ico-ok,.cf-ico-err{display:none}
.cf-toast-ok .cf-ico-ok,.cf-toast-err .cf-ico-err{display:block}
.cf-toast-text{flex:1;min-width:0;font-size:.96rem;font-weight:600;line-height:1.4;color:var(--cf-text)}
.cf-toast-close{flex:0 0 auto;background:transparent;border:0;color:var(--cf-muted);font:inherit;font-size:1.35rem;line-height:1;padding:.25rem .45rem;margin:0;border-radius:6px;cursor:pointer}
.cf-toast-close:hover{color:var(--cf-text);background:var(--cf-bg)}
.cf-toast-close:focus-visible{outline:2px solid var(--cf-accent);outline-offset:1px}
.cf-toast-bar{display:block;height:3px;width:100%;transform-origin:left center;transform:scaleX(1)}
.cf-toast-ok .cf-toast-bar{background:var(--cf-ok)}
.cf-toast-err .cf-toast-bar{background:var(--cf-err)}
.cf-toast.is-open.cf-toast-ok .cf-toast-bar{animation:cf-toast-cd 6s linear forwards}
.cf-toast.is-open.cf-toast-err .cf-toast-bar{animation:cf-toast-cd 8s linear forwards}
.cf-toast:hover .cf-toast-bar,.cf-toast:focus-within .cf-toast-bar{animation-play-state:paused}
@keyframes cf-toast-cd{from{transform:scaleX(1)}to{transform:scaleX(0)}}
@media (prefers-reduced-motion:reduce){
  .cf-toast{transform:translate(-50%,0);transition:opacity .15s ease}
  .cf-toast.is-open .cf-toast-bar{animation:none!important}
}
@media (max-width:540px){
  .cf-main{padding:1.25rem .75rem 2rem}
  .cf-wrap{padding:1.2rem;border-radius:12px}
  .cf-header-inner,.cf-footer-inner{padding:.85rem 1rem}
  .cf-header-actions{margin-left:0}
  .cf-body.cf-has-header .cf-toast{top:7.25rem}
  .cf-body.cf-has-header.cf-has-tagline .cf-toast{top:8.5rem}
}
EOT_X;
}

function cf_toast_html(): string {
    return '<div class="cf-toast" role="status" aria-live="polite" aria-hidden="true">'
        . '<div class="cf-toast-inner">'
        . '<span class="cf-toast-badge" aria-hidden="true">'
        . '<svg class="cf-ico-ok" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>'
        . '<svg class="cf-ico-err" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 8v5"/><path d="M12 16h.01"/></svg>'
        . '</span>'
        . '<span class="cf-toast-text"></span>'
        . '<button type="button" class="cf-toast-close" aria-label="Dismiss notification">&times;</button>'
        . '</div><span class="cf-toast-bar" aria-hidden="true"></span></div>' . "\n";
}

function cf_theme_btn_html(): string {
    return '<button type="button" class="cf-theme-btn" data-cf-theme-toggle aria-label="Toggle light or dark theme" aria-pressed="false">'
        . '<svg class="cf-ico-moon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>'
        . '<svg class="cf-ico-sun" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>'
        . '<span class="cf-theme-lbl-dark">Dark</span><span class="cf-theme-lbl-light">Light</span>'
        . '</button>';
}

function cf_header_html(array $c): string {
    $showHdr = !empty($c['show_header']);
    $siteName = $showHdr ? trim((string)($c['site_name'] ?? '')) : '';
    $siteUrl = ($showHdr && cf_url_ok((string)($c['site_url'] ?? ''))) ? (string)$c['site_url'] : '';
    $tagline = $showHdr ? trim((string)($c['tagline'] ?? '')) : '';
    $links = $showHdr && is_array($c['header_links'] ?? null) ? $c['header_links'] : [];
    $hasBrand = ($siteName !== '' || $tagline !== '');
    $hasLinks = count($links) > 0;
    $hasBtn = !empty($c['theme_toggle']);
    if (!$hasBrand && !$hasLinks && !$hasBtn) return '';
    if (!$hasBrand && !$hasLinks && $hasBtn) {
        return '<div class="cf-topbar-min">' . cf_theme_btn_html() . "</div>\n";
    }
    $o = '<header class="cf-header"><div class="cf-header-inner"><div class="cf-header-row">';
    if ($hasBrand) {
        $o .= '<div class="cf-brand">';
        if ($siteName !== '') {
            $o .= $siteUrl !== ''
                ? '<a class="cf-site-link" href="' . h($siteUrl) . '">' . h($siteName) . '</a>'
                : '<span class="cf-site-name">' . h($siteName) . '</span>';
        }
        if ($tagline !== '') {
            $o .= '<p class="cf-tagline">' . h($tagline) . '</p>';
        }
        $o .= '</div>';
    }
    if ($hasLinks || $hasBtn) {
        $o .= '<div class="cf-header-actions">';
        foreach ($links as $lk) {
            if (!is_array($lk) || !cf_url_ok((string)($lk['url'] ?? ''))) continue;
            $nt = !empty($lk['new_tab']) ? ' target="_blank" rel="noopener noreferrer"' : '';
            $o .= '<a class="cf-nav-link" href="' . h((string)$lk['url']) . '"' . $nt . '>' . h((string)($lk['label'] ?? 'Link')) . '</a>';
        }
        if ($hasBtn) {
            $o .= cf_theme_btn_html();
        }
        $o .= '</div>';
    }
    return $o . "</div></div></header>\n";
}

function cf_footer_html(array $c): string {
    if (empty($c['show_footer'])) return '';
    $text = trim((string)($c['footer_text'] ?? ''));
    $links = is_array($c['footer_links'] ?? null) ? $c['footer_links'] : [];
    if ($text === '' && !$links) return '';
    $o = '<footer class="cf-footer"><div class="cf-footer-inner">';
    if ($text !== '') $o .= '<p>' . h($text) . '</p>';
    if ($links) {
        $o .= '<nav class="cf-footer-links' . ($text !== '' ? ' cf-has-text' : '') . '" aria-label="Footer links">';
        foreach ($links as $lk) {
            if (!is_array($lk) || !cf_url_ok((string)($lk['url'] ?? ''))) continue;
            $nt = !empty($lk['new_tab']) ? ' target="_blank" rel="noopener noreferrer"' : '';
            $o .= '<a class="cf-footer-link" href="' . h((string)$lk['url']) . '"' . $nt . '>' . h((string)($lk['label'] ?? 'Link')) . '</a>';
        }
        $o .= '</nav>';
    }
    return $o . "</div></footer>\n";
}

function cf_theme_init_js(string $defTheme): string {
    $d = in_array($defTheme, ['system', 'light', 'dark'], true) ? $defTheme : 'system';
    return "(function(){try{var t=localStorage.getItem('cf_theme');if(t!=='dark'&&t!=='light'){t='{$d}'==='system'?(window.matchMedia&&window.matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light'):'{$d}';}document.documentElement.setAttribute('data-cf-theme',t);}catch(e){}})();";
}

function cf_theme_toggle_js(): string {
    return "(function(){var r=document.documentElement,btns=document.querySelectorAll('[data-cf-theme-toggle]');function isDark(){var a=r.getAttribute('data-cf-theme');if(a==='dark')return true;if(a==='light')return false;return !!(window.matchMedia&&window.matchMedia('(prefers-color-scheme: dark)').matches);}function sync(){var d=isDark();for(var i=0;i<btns.length;i++){btns[i].setAttribute('aria-pressed',d?'true':'false');}}sync();for(var i=0;i<btns.length;i++){btns[i].addEventListener('click',function(){var next=isDark()?'light':'dark';r.setAttribute('data-cf-theme',next);try{localStorage.setItem('cf_theme',next);}catch(e){}sync();});}})();";
}

function cf_html(array $c, string $m): string {
    $st = $m === 'static';
    $act = $st ? 'https://api.web3forms.com/submit' : '#';
    $o = '<div class="cf-wrap">' . "\n" . '<h2 class="cf-title">' . h($c['title']) . "</h2>\n";
    $o .= '<form class="cf-form" method="post" action="' . $act . "\">\n";
    if ($st) {
        $subClean = trim((string)(preg_replace('/\{\w+\}/', '', $c['subject']) ?? '')) ?: 'New contact message';
        $o .= '<input type="hidden" name="access_key" value="' . h($c['w3f_key']) . '"><input type="hidden" name="subject" value="' . h($subClean) . '">';
        if ($c['redirect'] !== '') $o .= '<input type="hidden" name="redirect" value="' . h($c['redirect']) . '">';
        $o .= '<input type="checkbox" name="botcheck" class="cf-hp" tabindex="-1" autocomplete="off" data-lpignore="true" data-1p-ignore="true" data-bwignore="true" data-form-type="other">' . "\n";
    } else {
        $o .= '<div class="cf-hp" aria-hidden="true"><label for="cf_note_ref">Leave blank</label><input type="text" id="cf_note_ref" name="cf_note_ref" tabindex="-1" autocomplete="off" data-lpignore="true" data-1p-ignore="true" data-bwignore="true" data-form-type="other"></div>' . "\n";
    }
    foreach ($c['fields'] as $f) {
        $id = 'cf_' . $f['name'];
        $n = h($f['name']);
        $r = $f['required'] ? ' required' : '';
        $star = $f['required'] ? ' <span class="cf-req" aria-hidden="true">*</span>' : '';
        $ph = $f['placeholder'] !== '' ? ' placeholder="' . h($f['placeholder']) . '"' : '';
        $ml = ' maxlength="' . (int)$f['max'] . '"';
        $o .= '<div class="cf-row">';
        if ($f['type'] === 'checkbox') {
            $o .= '<label class="cf-check"><input type="checkbox" id="' . $id . '" name="' . $n . '" value="1"' . $r . '> ' . h($f['label']) . $star . '</label>';
        } else {
            $o .= '<label class="cf-label" for="' . $id . '">' . h($f['label']) . $star . '</label>';
            if ($f['type'] === 'textarea') {
                $o .= '<textarea class="cf-input" id="' . $id . '" name="' . $n . '" rows="6"' . $ml . $ph . $r . '></textarea>';
            } elseif ($f['type'] === 'select') {
                $o .= '<select class="cf-input" id="' . $id . '" name="' . $n . '"' . $r . '><option value="">Choose…</option>' . implode('', array_map(fn($v) => '<option>' . h($v) . '</option>', $f['options'])) . '</select>';
            } else {
                $o .= '<input class="cf-input" type="' . $f['type'] . '" id="' . $id . '" name="' . $n . '"' . $ml . $ph . $r . ($f['type'] === 'email' ? ' autocomplete="email"' : '') . '>';
            }
        }
        $o .= "</div>\n";
    }
    $o .= '<button class="cf-btn" type="submit">' . h($c['button']) . "</button>\n</form>\n";
    if (!$st) {
        $o .= cf_toast_html();
    }
    return $o . "</div>\n";
}

function cf_page_title(array $c): string {
    return $c['site_name'] !== '' ? ($c['title'] . ' — ' . $c['site_name']) : $c['title'];
}

/* ---------- Generated-file templates ---------- */
const T_SEND = <<<'EOT_X'
<?php
declare(strict_types=1);
$cf = require __DIR__ . '/config.php';
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Cache-Control: no-store, private');
header("Content-Security-Policy: default-src 'none'; frame-ancestors 'self'");

function cf_log(string $m): void {
    $clean = trim((string)(preg_replace('/[\r\n\x00-\x1F\x7F]+/', ' ', $m) ?? ''));
    error_log('[contact-form] ' . substr($clean, 0, 220));
}
function cf_u8_clean(string $s): string {
    if (preg_match('//u', $s) === 1) return $s;
    if (function_exists('iconv')) { $c = @iconv('UTF-8', 'UTF-8//IGNORE', $s); if (is_string($c)) return $c; }
    if (function_exists('mb_convert_encoding')) return mb_convert_encoding($s, 'UTF-8', 'UTF-8');
    return '';
}
function cf_u8_len(string $s): int { return function_exists('mb_strlen') ? mb_strlen($s, 'UTF-8') : strlen($s); }
function cf_u8_sub(string $s, int $n): string { return function_exists('mb_substr') ? mb_substr($s, 0, $n, 'UTF-8') : substr($s, 0, $n); }
function cf_https(array $cf): bool {
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (!empty($cf['ip_header']) && strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https');
}
function cf_ip(array $cf): string {
    if (!empty($cf['ip_header']) && !empty($_SERVER[$cf['ip_header']])) {
        $cand = trim((string)$_SERVER[$cf['ip_header']]);
        if (filter_var($cand, FILTER_VALIDATE_IP) !== false) return $cand;
    }
    return (string)($_SERVER['REMOTE_ADDR'] ?? '');
}
function cf_host(): string {
    return strtolower((string)(preg_replace('/:\d+\z/', '', (string)($_SERVER['HTTP_HOST'] ?? '')) ?? ''));
}
function cf_rate_tx(string $file, callable $fn): mixed {
    $dir = dirname($file);
    if (!is_dir($dir) && !@mkdir($dir, 0700, true) && !is_dir($dir)) {
        cf_log('Cannot create storage directory (check folder permissions)');
        return null;
    }
    $fp = @fopen($file, 'c+');
    if ($fp === false) {
        cf_log('Cannot open storage/rate.json (check file permissions)');
        return null;
    }
    @chmod($file, 0600);
    if (!flock($fp, LOCK_EX)) {
        fclose($fp);
        cf_log('Cannot lock storage/rate.json');
        return null;
    }
    $raw = stream_get_contents($fp);
    $decoded = is_string($raw) ? json_decode($raw, true) : null;
    $now = time();
    $clean = ['ips' => [], 'bad' => [], 'global' => [], 'used' => []];
    if (is_array($decoded) && isset($decoded['ips']) && is_array($decoded['ips'])) {
        foreach ($decoded['ips'] as $kk => $v) {
            if (!is_string($kk) || !is_array($v)) continue;
            $f = array_values(array_filter($v, fn($t) => is_int($t) && $t > $now - 86400));
            if ($f) $clean['ips'][$kk] = $f;
        }
        if (isset($decoded['bad']) && is_array($decoded['bad'])) {
            foreach ($decoded['bad'] as $kk => $v) {
                if (!is_string($kk) || !is_array($v)) continue;
                $f = array_values(array_filter($v, fn($t) => is_int($t) && $t > $now - 600));
                if ($f) $clean['bad'][$kk] = $f;
            }
        }
        if (isset($decoded['global']) && is_array($decoded['global'])) {
            $clean['global'] = array_values(array_filter($decoded['global'], fn($t) => is_int($t) && $t > $now - 86400));
        }
        if (isset($decoded['used']) && is_array($decoded['used'])) {
            foreach ($decoded['used'] as $uh => $ut) {
                if (is_string($uh) && is_int($ut) && $ut > $now - 86400) $clean['used'][$uh] = $ut;
            }
        }
    }
    if (count($clean['ips']) > 5000) $clean['ips'] = array_slice($clean['ips'], -5000, null, true);
    if (count($clean['bad']) > 5000) $clean['bad'] = array_slice($clean['bad'], -5000, null, true);
    if (count($clean['global']) > 10000) $clean['global'] = array_slice($clean['global'], -10000);
    if (count($clean['used']) > 10000) $clean['used'] = array_slice($clean['used'], -10000, null, true);
    [$nextState, $result, $dirty] = $fn($clean, $now);
    if ($dirty) {
        ftruncate($fp, 0);
        rewind($fp);
        fwrite($fp, (string)json_encode($nextState));
        fflush($fp);
    }
    flock($fp, LOCK_UN);
    fclose($fp);
    return $result;
}
function cf_record_bad(string $file, string $k): void {
    cf_rate_tx($file, function (array $d, int $now) use ($k): array {
        $d['bad'][$k][] = $now;
        return [$d, true, true];
    });
}

if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Strict', 'secure' => cf_https($cf)]);
    session_start();
}
$json = str_contains((string)($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json');
function out(bool $ok, string $m, int $code = 200, array $extra = []): never {
    global $cf, $json;
    http_response_code($code);
    $r = $ok ? (string)($cf['redirect'] ?? '') : '';
    if ($json) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(array_merge(['ok' => $ok, 'message' => $m, 'redirect' => $r], $extra), JSON_INVALID_UTF8_SUBSTITUTE);
    } elseif ($ok && $r !== '' && preg_match('~^https?://[^\s"\'<>]+\z~i', $r) === 1) {
        header('Location: ' . $r);
    } else {
        $hostHdr = cf_host();
        $ref = (string)($_SERVER['HTTP_REFERER'] ?? '');
        $refHost = strtolower((string)parse_url($ref, PHP_URL_HOST));
        $refPath = (string)parse_url($ref, PHP_URL_PATH);
        $back = ($hostHdr !== '' && $refHost === $hostHdr && $refPath !== '' && str_starts_with($refPath, '/') && !str_starts_with($refPath, '//'))
            ? '<p><a href="' . htmlspecialchars($refPath, ENT_QUOTES, 'UTF-8') . '">&larr; Back to form</a></p>'
            : '<p>Please use your browser&rsquo;s Back button to return.</p>';
        header('Content-Type: text/html; charset=utf-8');
        echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Contact</title></head><body><p>' . htmlspecialchars($m, ENT_QUOTES, 'UTF-8') . '</p>' . $back . '</body></html>';
    }
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') { header('Allow: POST'); out(false, 'Method not allowed.', 405); }
if ((int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 65536) out(false, 'Request too large.', 413);

$rateFile = __DIR__ . '/storage/rate.json';
$ip = cf_ip($cf);
$k = hash('sha256', $cf['salt'] . $ip);
$gHourLimit = max(1, (int)($cf['global_hourly'] ?? 30));
$gDayLimit = max(1, (int)($cf['global_daily'] ?? 90));
if ($gHourLimit > $gDayLimit) $gHourLimit = $gDayLimit;

// Bad-request flood guard (protects against bad-token, honeypot, and validation-spam floods)
$badBlocked = cf_rate_tx($rateFile, fn(array $d, int $now): array => [$d, count($d['bad'][$k] ?? []) >= 20, false]);
if ($badBlocked === null) out(false, $cf['error'], 500);
if ($badBlocked === true) {
    header('Retry-After: 600');
    out(false, 'Too many requests. Please try again later.', 429);
}

$hostHdr = cf_host();
$src = strtolower((string)parse_url((string)($_SERVER['HTTP_ORIGIN'] ?? ($_SERVER['HTTP_REFERER'] ?? '')), PHP_URL_HOST));
if ($hostHdr === '' || $src === '' || !hash_equals($hostHdr, $src)) {
    cf_record_bad($rateFile, $k);
    cf_log('Origin mismatch: host=' . $hostHdr . ' src=' . $src);
    out(false, $cf['error'], 403);
}

$tok = is_string($_SESSION['cf_csrf'] ?? null) ? $_SESSION['cf_csrf'] : '';
$postTok = is_string($_POST['cf_csrf'] ?? null) ? $_POST['cf_csrf'] : '';
if ($tok === '' || $postTok === '' || !hash_equals($tok, $postTok)) {
    cf_record_bad($rateFile, $k);
    cf_log($tok === '' ? 'CSRF session token missing (check session cookies/HTTPS)' : 'CSRF mismatch');
    out(false, $cf['error'], 403);
}

$hp = $_POST['cf_note_ref'] ?? '';
if (!is_string($hp)) { cf_record_bad($rateFile, $k); out(false, $cf['error'], 400); }
if ($hp !== '') {
    cf_record_bad($rateFile, $k);
    cf_log('Honeypot triggered'); // no content logged
    out(true, $cf['success']); // fake success so bots do not learn they were caught
}

$tsRaw = is_string($_POST['cf_ts'] ?? null) ? $_POST['cf_ts'] : '';
$nidRaw = is_string($_POST['cf_nid'] ?? null) ? $_POST['cf_nid'] : '';
$sigRaw = is_string($_POST['cf_sig'] ?? null) ? $_POST['cf_sig'] : '';
$ts = (int)$tsRaw;
if ($ts <= 0 || preg_match('/^[0-9a-f]{32}\z/', $nidRaw) !== 1 || !hash_equals(hash_hmac('sha256', $ts . '|' . $nidRaw . '|' . $tok, $cf['secret']), $sigRaw)) {
    cf_record_bad($rateFile, $k);
    cf_log('HMAC timestamp/token check failed');
    out(false, $cf['error'], 400);
}
$age = time() - $ts;
if ($age < 3) out(false, 'Please take a moment before sending.', 400);
if ($age > 86400) out(false, 'This form has expired. Please reload the page.', 400);

// Pre-check replay, per-IP send cap, and global cap without burning a send slot on validation typos
$nidHash = hash('sha256', $cf['salt'] . ':nid:' . $nidRaw);
$chk = cf_rate_tx($rateFile, function (array $d, int $now) use ($k, $nidHash, $gHourLimit, $gDayLimit): array {
    if (isset($d['used'][$nidHash])) {
        $d['bad'][$k][] = $now;
        return [$d, 'replay', true];
    }
    $hits = $d['ips'][$k] ?? [];
    $recent = count(array_filter($hits, fn($t) => $t > $now - 600));
    if ($recent >= 5 || count($hits) >= 15) return [$d, 'ip_cap', false];
    $gRecent = count(array_filter($d['global'], fn($t) => $t > $now - 3600));
    if ($gRecent >= $gHourLimit || count($d['global']) >= $gDayLimit) return [$d, 'global_cap', false];
    return [$d, 'ok', false];
});
if ($chk === null) out(false, $cf['error'], 500);
if ($chk === 'replay') { cf_log('Replayed form token rejected'); out(false, 'This form was already submitted. Please reload the page.', 400); }
if ($chk === 'ip_cap') { header('Retry-After: 600'); out(false, 'Too many messages. Please try again later.', 429); }
if ($chk === 'global_cap') { cf_log('Global send cap reached'); header('Retry-After: 3600'); out(false, 'This form is temporarily unavailable. Please try again later.', 503); }

$vals = [];
$fields = is_array($cf['fields'] ?? null) ? $cf['fields'] : [];
foreach ($fields as $f) { // whitelist: unknown POST keys are ignored
    if (!is_array($f)) continue;
    $n = trim((string)($f['name'] ?? ''));
    if ($n === '' || preg_match('/^[a-z0-9_]+\z/i', $n) !== 1) continue;
    $ft = (string)($f['type'] ?? 'text');
    $fl = (string)($f['label'] ?? $n);
    $defMax = $ft === 'textarea' ? 3000 : ($ft === 'email' ? 254 : 200);
    $fMax = max(1, min(5000, (int)($f['max'] ?? $defMax)));
    $fOpts = is_array($f['options'] ?? null) ? $f['options'] : [];
    $v = $_POST[$n] ?? '';
    if (!is_string($v)) { cf_record_bad($rateFile, $k); out(false, $cf['error'], 400); }
    $v = cf_u8_clean($v);
    $v = (string)(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', trim($v)) ?? '');
    $v = $ft === 'textarea' ? str_replace("\r\n", "\n", $v) : trim((string)(preg_replace('/[\r\n]+/', ' ', $v) ?? ''));
    if ($ft === 'checkbox') $v = $v !== '' ? 'Yes' : '';
    if ($v === '') {
        if (!empty($f['required'])) { cf_record_bad($rateFile, $k); out(false, 'Please fill in: ' . $fl, 422); }
        $vals[$n] = '';
        continue;
    }
    if (cf_u8_len($v) > $fMax) { cf_record_bad($rateFile, $k); out(false, $fl . ' is too long.', 422); }
    if ($ft === 'email' && filter_var($v, FILTER_VALIDATE_EMAIL) === false) { cf_record_bad($rateFile, $k); out(false, 'Please enter a valid email address.', 422); }
    if ($ft === 'select' && !in_array($v, $fOpts, true)) { cf_record_bad($rateFile, $k); out(false, 'Invalid choice for ' . $fl, 422); }
    $vals[$n] = $v;
}

$all = implode("\n", $vals);
if (preg_match_all('~https?://|www\.~i', $all) > (int)($cf['max_urls'] ?? 2)) {
    cf_record_bad($rateFile, $k);
    out(false, 'Too many links in your message.', 422);
}
foreach (is_array($cf['blocked'] ?? null) ? $cf['blocked'] : [] as $w) {
    if (is_string($w) && $w !== '' && stripos($all, $w) !== false) {
        cf_record_bad($rateFile, $k);
        cf_log('Blocked word matched');
        out(false, $cf['error'], 422);
    }
}

if (!empty($cf['turnstile_secret'])) {
    if (!function_exists('curl_init')) {
        cf_log('Turnstile requires PHP cURL extension');
        out(false, $cf['error'], 500);
    }
    $tsResp = is_string($_POST['cf-turnstile-response'] ?? null) ? $_POST['cf-turnstile-response'] : '';
    $ch = curl_init('https://challenges.cloudflare.com/turnstile/v0/siteverify');
    if ($ch === false) { cf_log('Turnstile curl_init failed'); out(false, $cf['error'], 500); }
    $opts = [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query(['secret' => $cf['turnstile_secret'], 'response' => $tsResp, 'remoteip' => $ip]),
        CURLOPT_HTTPHEADER => ['User-Agent: ContactFormWizard/1.0'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 6,
        CURLOPT_TIMEOUT => 8,
    ];
    if (defined('CURLOPT_PROTOCOLS') && defined('CURLPROTO_HTTPS')) $opts[CURLOPT_PROTOCOLS] = CURLPROTO_HTTPS;
    if (defined('CURLOPT_REDIR_PROTOCOLS') && defined('CURLPROTO_HTTPS')) $opts[CURLOPT_REDIR_PROTOCOLS] = CURLPROTO_HTTPS;
    curl_setopt_array($ch, $opts);
    $rawTs = curl_exec($ch);
    $tsErr = curl_errno($ch);
    if ($tsErr !== 0) { cf_log('Turnstile cURL error ' . $tsErr); out(false, $cf['error'], 502); }
    $r = is_string($rawTs) ? json_decode($rawTs, true) : null;
    if (empty($r['success'])) { cf_record_bad($rateFile, $k); out(false, 'Spam check failed. Please try again.', 400); }
}

// Atomic commit: consume single-use token, per-IP send slot, and global quota slot together
$commit = cf_rate_tx($rateFile, function (array $d, int $now) use ($k, $nidHash, $gHourLimit, $gDayLimit): array {
    if (isset($d['used'][$nidHash])) return [$d, 'replay', false];
    $hits = $d['ips'][$k] ?? [];
    $recent = count(array_filter($hits, fn($t) => $t > $now - 600));
    if ($recent >= 5 || count($hits) >= 15) return [$d, 'ip_cap', false];
    $gRecent = count(array_filter($d['global'], fn($t) => $t > $now - 3600));
    if ($gRecent >= $gHourLimit || count($d['global']) >= $gDayLimit) return [$d, 'global_cap', false];
    $d['used'][$nidHash] = $now;
    $d['ips'][$k][] = $now;
    $d['global'][] = $now;
    return [$d, 'ok', true];
});
if ($commit === null) out(false, $cf['error'], 500);
if ($commit === 'replay') { cf_log('Replayed form token rejected'); out(false, 'This form was already submitted. Please reload the page.', 400); }
if ($commit === 'ip_cap') { header('Retry-After: 600'); out(false, 'Too many messages. Please try again later.', 429); }
if ($commit === 'global_cap') { cf_log('Global send cap reached'); header('Retry-After: 3600'); out(false, 'This form is temporarily unavailable. Please try again later.', 503); }

$reply = '';
foreach ($fields as $f) {
    if (is_array($f) && ($f['type'] ?? '') === 'email' && !empty($vals[$f['name'] ?? ''])) { $reply = $vals[$f['name']]; break; }
}
$subject = (string)(preg_replace_callback('/\{(\w+)\}/', fn($m) => $vals[$m[1]] ?? '', (string)($cf['subject'] ?? '')) ?? '');
$subject = cf_u8_sub(trim((string)(preg_replace('/[\r\n\0]+/', ' ', $subject) ?? '')), 150) ?: 'New contact message';
$body = '';
foreach ($fields as $f) {
    if (!is_array($f)) continue;
    $fn = (string)($f['name'] ?? '');
    if (!array_key_exists($fn, $vals)) continue;
    $body .= (string)($f['label'] ?? $fn) . ":\n" . $vals[$fn] . "\n\n";
}
$body .= "--\nSent via the contact form on " . $hostHdr;

//__BACKEND__

try {
    $ok = deliver($cf, $subject, $body, $reply);
} catch (Throwable $e) {
    $ok = false;
    cf_log('Exception: ' . get_class($e));
}
if ($ok) {
    $nTs = time();
    $nNid = bin2hex(random_bytes(16));
    $nSig = hash_hmac('sha256', $nTs . '|' . $nNid . '|' . $tok, $cf['secret']);
    out(true, $cf['success'], 200, ['next' => ['ts' => $nTs, 'nid' => $nNid, 'sig' => $nSig]]);
}
out(false, $cf['error'], 502);
EOT_X;

const BE_API = <<<'EOT_X'
function http_json(string $url, array $hdr, array $payload): bool {
    if (!function_exists('curl_init')) {
        cf_log('PHP cURL extension is missing');
        return false;
    }
    $body = json_encode($payload);
    if ($body === false) {
        cf_log('JSON encode failed');
        return false;
    }
    $ch = curl_init($url);
    if ($ch === false) {
        cf_log('curl_init failed');
        return false;
    }
    $opts = [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $body,
        CURLOPT_HTTPHEADER => array_merge(['Content-Type: application/json', 'Accept: application/json', 'User-Agent: ContactFormWizard/1.0'], $hdr),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 6,
        CURLOPT_TIMEOUT => 12,
    ];
    if (defined('CURLOPT_PROTOCOLS') && defined('CURLPROTO_HTTPS')) $opts[CURLOPT_PROTOCOLS] = CURLPROTO_HTTPS;
    if (defined('CURLOPT_REDIR_PROTOCOLS') && defined('CURLPROTO_HTTPS')) $opts[CURLOPT_REDIR_PROTOCOLS] = CURLPROTO_HTTPS;
    curl_setopt_array($ch, $opts);
    $resp = curl_exec($ch);
    $errNo = curl_errno($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    if ($errNo !== 0) {
        cf_log('API cURL error ' . $errNo . ': ' . curl_error($ch));
        return false;
    }
    if ($code < 200 || $code >= 300) {
        $detail = '';
        $j = is_string($resp) ? json_decode($resp, true) : null;
        if (is_array($j)) {
            $n = (string)(preg_replace('/[\r\n\x00-\x1F\x7F]+/', ' ', (string)($j['name'] ?? $j['code'] ?? '')) ?? '');
            $m = (string)(preg_replace('/[\r\n\x00-\x1F\x7F]+/', ' ', (string)($j['message'] ?? '')) ?? '');
            $detail = trim(substr($n . ($m !== '' ? ': ' . $m : ''), 0, 160));
        }
        cf_log('API HTTP ' . $code . ($detail !== '' ? ' ' . $detail : ''));
        return false;
    }
    return true;
}
EOT_X;

const BE_RESEND = <<<'EOT_X'
function deliver(array $cf, string $subject, string $body, string $reply): bool {
    $fn = trim((string)(preg_replace('/[\r\n\0<>",;]+/', '', (string)$cf['from_name']) ?? ''));
    $from = $fn !== '' ? '"' . $fn . '" <' . $cf['from_email'] . '>' : $cf['from_email'];
    $p = ['from' => $from, 'to' => [$cf['to']], 'subject' => $subject, 'text' => $body];
    if ($reply !== '') $p['reply_to'] = $reply;
    return http_json('https://api.resend.com/emails', ['Authorization: Bearer ' . $cf['resend_key']], $p);
}
EOT_X;

const BE_BREVO = <<<'EOT_X'
function deliver(array $cf, string $subject, string $body, string $reply): bool {
    $p = ['sender' => ['name' => $cf['from_name'], 'email' => $cf['from_email']], 'to' => [['email' => $cf['to']]], 'subject' => $subject, 'textContent' => $body];
    if ($reply !== '') $p['replyTo'] = ['email' => $reply];
    return http_json('https://api.brevo.com/v3/smtp/email', ['api-key: ' . $cf['brevo_key']], $p);
}
EOT_X;

const BE_SENDMAIL = <<<'EOT_X'
function deliver(array $cf, string $subject, string $body, string $reply): bool {
    $enc = fn(string $s): string => function_exists('mb_encode_mimeheader')
        ? mb_encode_mimeheader($s, 'UTF-8', 'B', "\r\n")
        : (preg_match('/[^\x20-\x7E]/', $s) === 1 ? '=?UTF-8?B?' . base64_encode($s) . '?=' : $s);
    $fromName = trim((string)(preg_replace('/[\r\n\0<>",;]+/', '', (string)$cf['from_name']) ?? '')) ?: 'Website';
    $disp = preg_match('/[^\x20-\x7E]/', $fromName) === 1 ? $enc($fromName) : '"' . $fromName . '"';
    $h = [
        'From' => $disp . ' <' . $cf['from_email'] . '>',
        'MIME-Version' => '1.0',
        'Content-Type' => 'text/plain; charset=UTF-8',
    ];
    if ($reply !== '' && filter_var($reply, FILTER_VALIDATE_EMAIL) !== false) $h['Reply-To'] = $reply;
    $ok = @mail($cf['to'], $enc($subject), $body, $h);
    if (!$ok) cf_log('mail() returned false (check local MTA / sendmail setup)');
    return $ok;
}
EOT_X;

const BE_SQLITE = <<<'EOT_X'
function deliver(array $cf, string $subject, string $body, string $reply): bool {
    if (!extension_loaded('pdo_sqlite')) {
        cf_log('PDO SQLite extension is missing');
        return false;
    }
    $dir = __DIR__ . '/storage';
    if (!is_dir($dir) && !@mkdir($dir, 0700, true) && !is_dir($dir)) {
        cf_log('Cannot create storage directory for SQLite');
        return false;
    }
    $file = $dir . '/messages.sqlite';
    $db = new PDO('sqlite:' . $file, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $db->exec('CREATE TABLE IF NOT EXISTS messages(id INTEGER PRIMARY KEY AUTOINCREMENT, created_at TEXT, reply_to TEXT, subject TEXT, body TEXT)');
    $db->prepare('INSERT INTO messages(created_at,reply_to,subject,body) VALUES(?,?,?,?)')->execute([gmdate('c'), $reply, $subject, $body]);
    @chmod($file, 0600);
    if (!empty($cf['tg_token']) && !empty($cf['tg_chat']) && function_exists('curl_init')
        && preg_match('/^\d+:[A-Za-z0-9_-]+\z/', (string)$cf['tg_token']) === 1
        && preg_match('/^(-?\d+|@[A-Za-z0-9_]{5,})\z/', (string)$cf['tg_chat']) === 1) {
        $ch = curl_init('https://api.telegram.org/bot' . $cf['tg_token'] . '/sendMessage');
        if ($ch !== false) {
            $opts = [
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => ['chat_id' => $cf['tg_chat'], 'text' => 'New message received'], // ping only, never the message body
                CURLOPT_HTTPHEADER => ['User-Agent: ContactFormWizard/1.0'],
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CONNECTTIMEOUT => 6,
                CURLOPT_TIMEOUT => 8,
            ];
            if (defined('CURLOPT_PROTOCOLS') && defined('CURLPROTO_HTTPS')) $opts[CURLOPT_PROTOCOLS] = CURLPROTO_HTTPS;
            if (defined('CURLOPT_REDIR_PROTOCOLS') && defined('CURLPROTO_HTTPS')) $opts[CURLOPT_REDIR_PROTOCOLS] = CURLPROTO_HTTPS;
            curl_setopt_array($ch, $opts);
            curl_exec($ch);
            $tgErr = curl_errno($ch);
            $tgCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
            if ($tgErr !== 0 || $tgCode < 200 || $tgCode >= 300) {
                cf_log('Telegram ping failed (cURL ' . $tgErr . ', HTTP ' . $tgCode . ')');
            }
        }
    }
    return true;
}
EOT_X;

const T_INBOX = <<<'EOT_X'
<?php
declare(strict_types=1);
$cf = require __DIR__ . '/config.php';
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: no-referrer');
header('Cache-Control: no-store, private');
header('X-Robots-Tag: noindex, nofollow');
header("Content-Security-Policy: default-src 'none'; style-src 'unsafe-inline'; form-action 'self'; frame-ancestors 'none'");

$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (!empty($cf['ip_header']) && strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https');
ini_set('session.use_strict_mode', '1');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Strict', 'secure' => $isHttps]);
session_start();
$_SESSION['t'] ??= bin2hex(random_bytes(16));
$h = fn($s): string => htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');

$dir = __DIR__ . '/storage';
if (!is_dir($dir)) @mkdir($dir, 0700, true);
function db(): PDO {
    $db = new PDO('sqlite:' . __DIR__ . '/storage/messages.sqlite', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $db->exec('CREATE TABLE IF NOT EXISTS messages(id INTEGER PRIMARY KEY AUTOINCREMENT, created_at TEXT, reply_to TEXT, subject TEXT, body TEXT)');
    return $db;
}
function client_ip_hash(array $cf): string {
    $ip = (string)($_SERVER['REMOTE_ADDR'] ?? '');
    if (!empty($cf['ip_header']) && !empty($_SERVER[$cf['ip_header']])) {
        $cand = trim((string)$_SERVER[$cf['ip_header']]);
        if (filter_var($cand, FILTER_VALIDATE_IP) !== false) $ip = $cand;
    }
    return hash('sha256', (string)$cf['salt'] . ':inbox:' . $ip);
}
function login_gate(string $file, string $ipHash, bool $recordFail, bool $clear): bool {
    $fp = @fopen($file, 'c+');
    if ($fp === false) return true;
    @chmod($file, 0600);
    if (!flock($fp, LOCK_EX)) { fclose($fp); return true; }
    $raw = stream_get_contents($fp);
    $all = is_string($raw) ? (json_decode($raw, true) ?: []) : [];
    $now = time();
    foreach ($all as $k => $v) {
        if (!is_array($v)) { unset($all[$k]); continue; }
        $v = array_values(array_filter($v, fn($t) => is_int($t) && $t > $now - 900));
        if ($v) $all[$k] = $v; else unset($all[$k]);
    }
    if ($clear) { unset($all[$ipHash]); }
    $hits = $all[$ipHash] ?? [];
    $blocked = count($hits) >= 5;
    if ($recordFail && !$blocked) { $hits[] = $now; $all[$ipHash] = $hits; }
    if (count($all) > 2000) $all = array_slice($all, -2000, null, true);
    ftruncate($fp, 0);
    rewind($fp);
    fwrite($fp, (string)json_encode($all));
    fflush($fp);
    flock($fp, LOCK_UN);
    fclose($fp);
    return $blocked;
}

$lf = $dir . '/login.json';
$ipHash = client_ip_hash($cf);
$err = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $pt = is_string($_POST['t'] ?? null) ? $_POST['t'] : '';
    if (!hash_equals((string)$_SESSION['t'], $pt)) { http_response_code(403); exit('Bad request'); }
    if (isset($_POST['pw']) && is_string($_POST['pw'])) {
        if (login_gate($lf, $ipHash, false, false)) {
            $err = 'Too many attempts. Please wait 15 minutes.';
        } elseif ($cf['inbox_hash'] !== '' && password_verify($_POST['pw'], (string)$cf['inbox_hash'])) {
            login_gate($lf, $ipHash, false, true);
            session_regenerate_id(true);
            $_SESSION['t'] = bin2hex(random_bytes(16));
            $_SESSION['in'] = 1;
            header('Location: inbox.php');
            exit;
        } else {
            login_gate($lf, $ipHash, true, false);
            sleep(1);
            $err = 'Wrong password.';
        }
    } elseif (!empty($_SESSION['in'])) {
        if (isset($_POST['out'])) {
            $_SESSION = [];
            $p = session_get_cookie_params();
            setcookie(session_name(), '', ['expires' => time() - 42000, 'path' => $p['path'], 'domain' => $p['domain'], 'secure' => $p['secure'], 'httponly' => $p['httponly'], 'samesite' => $p['samesite']]);
            session_destroy();
            header('Location: inbox.php');
            exit;
        }
        if (isset($_POST['del']) && is_string($_POST['del'])) {
            db()->prepare('DELETE FROM messages WHERE id = ?')->execute([(int)$_POST['del']]);
            header('Location: inbox.php');
            exit;
        }
    }
}

echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Inbox</title></head><body style="font:17px/1.5 system-ui;max-width:46rem;margin:2rem auto;padding:0 1rem;color:#0f172a">';
$tf = '<input type="hidden" name="t" value="' . $h($_SESSION['t']) . '">';
if (empty($_SESSION['in'])) {
    echo '<h1>Inbox</h1><form method="post">' . $tf . '<input type="password" name="pw" autofocus autocomplete="current-password" style="font:inherit;padding:.5rem;border:1px solid #cbd5e1;border-radius:6px"> <button style="font:inherit;padding:.5rem 1rem;border:0;border-radius:6px;background:#2563eb;color:#fff;cursor:pointer">Log in</button></form>';
    if ($err !== '') echo '<p style="color:#b91c1c;font-weight:600">' . $h($err) . '</p>';
} else {
    echo '<form method="post" style="float:right">' . $tf . '<button name="out" value="1" style="font:inherit;padding:.4rem .9rem;border-radius:6px;border:1px solid #cbd5e1;background:#f8fafc;cursor:pointer">Log out</button></form><h1>Messages</h1>';
    $rows = db()->query('SELECT id, created_at, reply_to, subject, body FROM messages ORDER BY id DESC LIMIT 200')->fetchAll(PDO::FETCH_ASSOC);
    if (!$rows) echo '<p style="color:#475569">No messages yet.</p>';
    foreach ($rows as $m) {
        echo '<article style="border:1px solid #e2e8f0;border-radius:10px;padding:1rem;margin:1rem 0">'
            . '<h3 style="margin:0">' . $h($m['subject']) . '</h3>'
            . '<small style="color:#475569">' . $h($m['created_at']) . ' &middot; ' . $h($m['reply_to'] ?: 'no reply address') . '</small>'
            . '<pre style="white-space:pre-wrap;font:inherit;margin:.8rem 0">' . $h($m['body']) . '</pre>'
            . '<details style="display:inline-block"><summary style="cursor:pointer;color:#b91c1c;font-size:.95rem">Delete</summary>'
            . '<form method="post" style="margin-top:.4rem">' . $tf . '<button name="del" value="' . (int)$m['id'] . '" style="font:inherit;padding:.35rem .8rem;border:0;border-radius:6px;background:#b91c1c;color:#fff;cursor:pointer">Confirm delete</button></form>'
            . '</details></article>';
    }
}
echo '</body></html>';
EOT_X;

const T_CONTACT = <<<'EOT_X'
<?php
declare(strict_types=1);
$cfCfg = require __DIR__ . '/config.php';
$cfCfg = is_array($cfCfg) ? $cfCfg : [];
$cf_h = static fn(mixed $v): string => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');

if (!function_exists('cf_safe_url')) {
    function cf_safe_url(string $u): string {
        $u = trim($u);
        if ($u === '' || preg_match('/[\x00-\x1F\x7F]/', $u) === 1 || str_contains($u, '\\')) return '';
        return preg_match('~^(?:https?://[^\s"\'<>]+|/(?!/)[^\s"\'<>]*)\z~i', $u) === 1 ? $u : '';
    }
}
if (!function_exists('cf_clean_links')) {
    function cf_clean_links(mixed $raw): array {
        if (!is_array($raw)) return [];
        $out = [];
        foreach (array_slice($raw, 0, 8) as $item) {
            if (!is_array($item)) continue;
            $url = cf_safe_url(is_scalar($item['url'] ?? null) ? (string)$item['url'] : '');
            if ($url === '') continue;
            $lbl = trim((string)(preg_replace('/[\r\n\0]+/', ' ', is_scalar($item['label'] ?? null) ? (string)$item['label'] : '') ?? ''));
            if ($lbl === '') {
                $host = (string)(parse_url($url, PHP_URL_HOST) ?? '');
                $lbl = $host !== '' ? $host : 'Link';
            }
            $out[] = ['label' => $lbl, 'url' => $url, 'new_tab' => !empty($item['new_tab'])];
        }
        return $out;
    }
}

$cfHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (!empty($cfCfg['ip_header']) && strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https');
$cf_nonce = base64_encode(random_bytes(16));
$cfTsOn = trim((string)($cfCfg['turnstile_site'] ?? '')) !== '';
$cfFormTitle = trim((string)($cfCfg['title'] ?? '')) ?: 'Contact us';
$cfShowHeader = !empty($cfCfg['show_header']);
$cfSiteName = $cfShowHeader ? trim((string)($cfCfg['site_name'] ?? '')) : '';
$cfSiteUrl = $cfShowHeader ? cf_safe_url((string)($cfCfg['site_url'] ?? '')) : '';
$cfTagline = $cfShowHeader ? trim((string)($cfCfg['tagline'] ?? '')) : '';
$cfHeaderLinks = $cfShowHeader ? cf_clean_links($cfCfg['header_links'] ?? []) : [];
$cfShowFooter = !empty($cfCfg['show_footer']);
$cfFooterText = $cfShowFooter ? trim((string)($cfCfg['footer_text'] ?? '')) : '';
$cfFooterLinks = $cfShowFooter ? cf_clean_links($cfCfg['footer_links'] ?? []) : [];
$cfThemeToggle = !empty($cfCfg['theme_toggle']);
$cfDefTheme = in_array($cfCfg['default_theme'] ?? '', ['system', 'light', 'dark'], true) ? (string)$cfCfg['default_theme'] : 'system';
$cfAccent = (is_string($cfCfg['accent'] ?? null) && preg_match('/^#[0-9a-f]{6}\z/i', $cfCfg['accent']) === 1) ? $cfCfg['accent'] : '#2563eb';
$cfPageTitle = $cfSiteName !== '' ? ($cfFormTitle . ' — ' . $cfSiteName) : $cfFormTitle;
$cfHasBrand = ($cfSiteName !== '' || $cfTagline !== '');
$cfHasHeaderBar = ($cfHasBrand || count($cfHeaderLinks) > 0);
$cfHasMinBar = (!$cfHasHeaderBar && $cfThemeToggle);
$cfBodyCls = 'cf-body';
if ($cfHasHeaderBar) {
    $cfBodyCls .= ' cf-has-header';
    if ($cfTagline !== '') $cfBodyCls .= ' cf-has-tagline';
} elseif ($cfHasMinBar) {
    $cfBodyCls .= ' cf-has-minbar';
}
$cfStyleSrc = $cfTsOn ? " 'unsafe-inline'" : " 'nonce-{$cf_nonce}'";
$cfSrc = $cfTsOn ? ' https://challenges.cloudflare.com' : '';
$cfFrameSrc = $cfTsOn ? ' frame-src https://challenges.cloudflare.com;' : '';
$cf_skip_css = true;
unset($cfCfg);

ini_set('session.use_strict_mode', '1');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Strict', 'secure' => $cfHttps]);
session_start();
header('Cache-Control: no-store, private');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Content-Security-Policy: default-src 'self'; style-src 'self'{$cfStyleSrc}; script-src 'self' 'nonce-{$cf_nonce}'{$cfSrc}; connect-src 'self'{$cfSrc};{$cfFrameSrc} form-action 'self'; base-uri 'none'; frame-ancestors 'self'");
$cfThemeBtn = '<button type="button" class="cf-theme-btn" data-cf-theme-toggle aria-label="Toggle light or dark theme" aria-pressed="false">'
    . '<svg class="cf-ico-moon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>'
    . '<svg class="cf-ico-sun" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>'
    . '<span class="cf-theme-lbl-dark">Dark</span><span class="cf-theme-lbl-light">Light</span></button>';
?><!doctype html>
<html lang="en" class="cf-page" data-cf-theme="<?= $cf_h($cfDefTheme) ?>"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><?php if ($cfTagline !== ''): ?><meta name="description" content="<?= $cf_h($cfTagline) ?>"><?php endif; ?><title><?= $cf_h($cfPageTitle) ?></title><link rel="stylesheet" href="contact.css"><style nonce="<?= $cf_h($cf_nonce) ?>">.cf-page,.cf-wrap,.cf-toast{--cf-accent:<?= $cfAccent ?>}</style><?php if ($cfThemeToggle): ?><script nonce="<?= $cf_h($cf_nonce) ?>">(function(){try{var t=localStorage.getItem('cf_theme');if(t!=='dark'&&t!=='light'){t='<?= $cfDefTheme ?>'==='system'?(window.matchMedia&&window.matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light'):'<?= $cfDefTheme ?>';}document.documentElement.setAttribute('data-cf-theme',t);}catch(e){}})();</script><?php endif; ?></head>
<body class="<?= $cfBodyCls ?>">
<?php if ($cfHasMinBar): ?>
<div class="cf-topbar-min"><?= $cfThemeBtn ?></div>
<?php elseif ($cfHasHeaderBar): ?>
<header class="cf-header"><div class="cf-header-inner"><div class="cf-header-row">
<?php if ($cfHasBrand): ?>
<div class="cf-brand">
<?php if ($cfSiteName !== ''): ?><?php if ($cfSiteUrl !== ''): ?><a class="cf-site-link" href="<?= $cf_h($cfSiteUrl) ?>"><?= $cf_h($cfSiteName) ?></a><?php else: ?><span class="cf-site-name"><?= $cf_h($cfSiteName) ?></span><?php endif; ?><?php endif; ?>
<?php if ($cfTagline !== ''): ?><p class="cf-tagline"><?= $cf_h($cfTagline) ?></p><?php endif; ?>
</div>
<?php endif; ?>
<?php if ($cfHeaderLinks || $cfThemeToggle): ?>
<div class="cf-header-actions">
<?php foreach ($cfHeaderLinks as $cfLk): ?><a class="cf-nav-link" href="<?= $cf_h($cfLk['url']) ?>"<?= $cfLk['new_tab'] ? ' target="_blank" rel="noopener noreferrer"' : '' ?>><?= $cf_h($cfLk['label']) ?></a><?php endforeach; ?>
<?php if ($cfThemeToggle) echo $cfThemeBtn; ?>
</div>
<?php endif; ?>
</div></div></header>
<?php endif; ?>
<main class="cf-main">
<?php include __DIR__ . '/embed-snippet.php'; ?>
</main>
<?php if ($cfShowFooter && ($cfFooterText !== '' || $cfFooterLinks)): ?>
<footer class="cf-footer"><div class="cf-footer-inner">
<?php if ($cfFooterText !== ''): ?><p><?= $cf_h($cfFooterText) ?></p><?php endif; ?>
<?php if ($cfFooterLinks): ?><nav class="cf-footer-links<?= $cfFooterText !== '' ? ' cf-has-text' : '' ?>" aria-label="Footer links"><?php foreach ($cfFooterLinks as $cfLk): ?><a class="cf-footer-link" href="<?= $cf_h($cfLk['url']) ?>"<?= $cfLk['new_tab'] ? ' target="_blank" rel="noopener noreferrer"' : '' ?>><?= $cf_h($cfLk['label']) ?></a><?php endforeach; ?></nav><?php endif; ?>
</div></footer>
<?php endif; ?>
<?php if ($cfThemeToggle): ?><script nonce="<?= $cf_h($cf_nonce) ?>">(function(){var r=document.documentElement,btns=document.querySelectorAll('[data-cf-theme-toggle]');function isDark(){var a=r.getAttribute('data-cf-theme');if(a==='dark')return true;if(a==='light')return false;return !!(window.matchMedia&&window.matchMedia('(prefers-color-scheme: dark)').matches);}function sync(){var d=isDark();for(var i=0;i<btns.length;i++){btns[i].setAttribute('aria-pressed',d?'true':'false');}}sync();for(var i=0;i<btns.length;i++){btns[i].addEventListener('click',function(){var next=isDark()?'light':'dark';r.setAttribute('data-cf-theme',next);try{localStorage.setItem('cf_theme',next);}catch(e){}sync();});}})();</script><?php endif; ?>
</body></html>
EOT_X;

const T_SNIP = <<<'EOT_X'
<?php
/* Contact form snippet. Include inside any PHP page on the SAME site:
   1) Call session_start() at the very top of that page before any HTML output.
   2) Inside a PHP block in your page body, run: include 'embed-snippet.php';
   3) Optional: if your page uses a CSP nonce, define $cf_nonce before including this file. */
$cfx = require __DIR__ . '/config.php';
$cfx = is_array($cfx) ? $cfx : [];
$cf_action = 'send.php'; // adjust if send.php lives in another folder (same domain only)
$cf_css = 'contact.css'; // adjust if contact.css lives in another folder
$cf_h = static fn(mixed $v): string => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
if (session_status() !== PHP_SESSION_ACTIVE) {
    if (!headers_sent()) {
        ini_set('session.use_strict_mode', '1');
        $cfSec = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (!empty($cfx['ip_header']) && strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https');
        session_set_cookie_params(['httponly' => true, 'samesite' => 'Strict', 'secure' => $cfSec]);
        session_start();
    } else {
        error_log('[contact-form] embed-snippet.php included after output started without session_start()');
        echo "<!-- Contact form warning: call session_start() before any HTML output so CSRF protection works. -->\n";
    }
}
if (session_status() === PHP_SESSION_ACTIVE && empty($_SESSION['cf_csrf'])) {
    $_SESSION['cf_csrf'] = bin2hex(random_bytes(16));
}
$cf_ts = time();
$cf_nid = bin2hex(random_bytes(16));
$cf_tok = session_status() === PHP_SESSION_ACTIVE ? (string)($_SESSION['cf_csrf'] ?? '') : '';
$cf_sig = hash_hmac('sha256', $cf_ts . '|' . $cf_nid . '|' . $cf_tok, (string)($cfx['secret'] ?? ''));
$cf_title = trim((string)($cfx['title'] ?? '')) ?: 'Contact us';
$cf_button = trim((string)($cfx['button'] ?? '')) ?: 'Send message';
$cf_err_msg = trim((string)($cfx['error'] ?? '')) ?: 'Sorry, something went wrong. Please try again.';
$cf_ts_site = trim((string)($cfx['turnstile_site'] ?? ''));
$cf_fields = is_array($cfx['fields'] ?? null) ? $cfx['fields'] : [];
$cf_nonce_attr = (!empty($cf_nonce) && is_string($cf_nonce)) ? ' nonce="' . $cf_h($cf_nonce) . '"' : '';
unset($cfx, $cf_tok);
?>
<?php if (empty($cf_skip_css)): ?><link rel="stylesheet" href="<?= $cf_h($cf_css) ?>">
<?php endif; ?><div class="cf-wrap">
<h2 class="cf-title"><?= $cf_h($cf_title) ?></h2>
<form class="cf-form" method="post" action="<?= $cf_h($cf_action) ?>" data-cf-err="<?= $cf_h($cf_err_msg) ?>">
<div class="cf-hp" aria-hidden="true"><label for="cf_note_ref">Leave blank</label><input type="text" id="cf_note_ref" name="cf_note_ref" tabindex="-1" autocomplete="off" data-lpignore="true" data-1p-ignore="true" data-bwignore="true" data-form-type="other"></div>
<input type="hidden" name="cf_csrf" value="<?= $cf_h($_SESSION['cf_csrf'] ?? '') ?>"><input type="hidden" name="cf_ts" value="<?= (int)$cf_ts ?>"><input type="hidden" name="cf_nid" value="<?= $cf_h($cf_nid) ?>"><input type="hidden" name="cf_sig" value="<?= $cf_h($cf_sig) ?>">
<?php foreach ($cf_fields as $cf_f):
    if (!is_array($cf_f)) continue;
    $cf_fn = trim((string)($cf_f['name'] ?? ''));
    if ($cf_fn === '' || preg_match('/^[a-z0-9_]+\z/i', $cf_fn) !== 1) continue;
    $cf_ft = in_array($cf_f['type'] ?? '', ['text', 'email', 'tel', 'textarea', 'select', 'checkbox'], true) ? (string)$cf_f['type'] : 'text';
    $cf_fl = (string)($cf_f['label'] ?? $cf_fn);
    $cf_fid = 'cf_' . $cf_fn;
    $cf_req = !empty($cf_f['required']);
    $cf_def = $cf_ft === 'textarea' ? 3000 : ($cf_ft === 'email' ? 254 : 200);
    $cf_max = max(1, min(5000, (int)($cf_f['max'] ?? $cf_def)));
    $cf_ph = (string)($cf_f['placeholder'] ?? '');
    $cf_opts = is_array($cf_f['options'] ?? null) ? $cf_f['options'] : [];
?>
<div class="cf-row"><?php if ($cf_ft === 'checkbox'): ?><label class="cf-check"><input type="checkbox" id="<?= $cf_h($cf_fid) ?>" name="<?= $cf_h($cf_fn) ?>" value="1"<?= $cf_req ? ' required' : '' ?>> <?= $cf_h($cf_fl) ?><?= $cf_req ? ' <span class="cf-req" aria-hidden="true">*</span>' : '' ?></label><?php else: ?><label class="cf-label" for="<?= $cf_h($cf_fid) ?>"><?= $cf_h($cf_fl) ?><?= $cf_req ? ' <span class="cf-req" aria-hidden="true">*</span>' : '' ?></label><?php if ($cf_ft === 'textarea'): ?><textarea class="cf-input" id="<?= $cf_h($cf_fid) ?>" name="<?= $cf_h($cf_fn) ?>" rows="6" maxlength="<?= $cf_max ?>"<?= $cf_ph !== '' ? ' placeholder="' . $cf_h($cf_ph) . '"' : '' ?><?= $cf_req ? ' required' : '' ?>></textarea><?php elseif ($cf_ft === 'select'): ?><select class="cf-input" id="<?= $cf_h($cf_fid) ?>" name="<?= $cf_h($cf_fn) ?>"<?= $cf_req ? ' required' : '' ?>><option value="">Choose…</option><?php foreach ($cf_opts as $cf_o): if (!is_string($cf_o) || $cf_o === '') continue; ?><option><?= $cf_h($cf_o) ?></option><?php endforeach; ?></select><?php else: ?><input class="cf-input" type="<?= $cf_h($cf_ft) ?>" id="<?= $cf_h($cf_fid) ?>" name="<?= $cf_h($cf_fn) ?>" maxlength="<?= $cf_max ?>"<?= $cf_ph !== '' ? ' placeholder="' . $cf_h($cf_ph) . '"' : '' ?><?= $cf_req ? ' required' : '' ?><?= $cf_ft === 'email' ? ' autocomplete="email"' : '' ?>><?php endif; ?><?php endif; ?></div>
<?php endforeach; ?>
<?php if ($cf_ts_site !== ''): ?><script<?= $cf_nonce_attr ?> src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script><div class="cf-row cf-turnstile" data-sitekey="<?= $cf_h($cf_ts_site) ?>"></div>
<?php endif; ?><button class="cf-btn" type="submit"><?= $cf_h($cf_button) ?></button>
</form>
<div class="cf-toast" role="status" aria-live="polite" aria-hidden="true"><div class="cf-toast-inner"><span class="cf-toast-badge" aria-hidden="true"><svg class="cf-ico-ok" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg><svg class="cf-ico-err" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 8v5"/><path d="M12 16h.01"/></svg></span><span class="cf-toast-text"></span><button type="button" class="cf-toast-close" aria-label="Dismiss notification">&times;</button></div><span class="cf-toast-bar" aria-hidden="true"></span></div>
<script<?= $cf_nonce_attr ?>>
(function(){var w=document.currentScript.parentNode,f=w.querySelector('form'),t=w.querySelector('.cf-toast'),tx=t.querySelector('.cf-toast-text'),cl=t.querySelector('.cf-toast-close'),errFb=f.getAttribute('data-cf-err')||'Sorry, something went wrong. Please try again.',tm=null,dur=6000;
function hide(){clearTimeout(tm);t.classList.remove('is-open');t.setAttribute('aria-hidden','true');}
function start(ms){clearTimeout(tm);tm=setTimeout(hide,ms);}
function show(ok,msg){dur=ok?6000:8000;t.setAttribute('role',ok?'status':'alert');t.setAttribute('aria-live',ok?'polite':'assertive');tx.textContent=msg||errFb;t.classList.remove('is-open','cf-toast-ok','cf-toast-err');t.classList.add(ok?'cf-toast-ok':'cf-toast-err');void t.offsetWidth;t.classList.add('is-open');t.setAttribute('aria-hidden','false');start(dur);}
cl.addEventListener('click',hide);
t.addEventListener('mouseenter',function(){clearTimeout(tm);});
t.addEventListener('mouseleave',function(){if(t.classList.contains('is-open'))start(Math.min(dur,3500));});
t.addEventListener('focusin',function(){clearTimeout(tm);});
t.addEventListener('focusout',function(){if(t.classList.contains('is-open'))start(Math.min(dur,3500));});
document.addEventListener('keydown',function(e){if(e.key==='Escape'&&t.classList.contains('is-open'))hide();});
f.addEventListener('submit',function(e){e.preventDefault();var b=f.querySelector('button[type="submit"]'),lbl=b.dataset.lbl||b.textContent;b.dataset.lbl=lbl;b.disabled=true;b.textContent='Sending…';hide();
fetch(f.getAttribute('action'),{method:'POST',body:new FormData(f),headers:{'Accept':'application/json'},credentials:'same-origin'})
.then(function(r){return r.json().catch(function(){return {ok:false,message:errFb};});})
.then(function(d){show(!!d.ok,d.message);if(d.ok){f.reset();if(d.next){['ts','nid','sig'].forEach(function(k){var el=f.querySelector('input[name="cf_'+k+'"]');if(el&&d.next[k]!==undefined){el.value=String(d.next[k]);el.defaultValue=String(d.next[k]);}});}if(typeof d.redirect==='string'&&/^https?:\/\//i.test(d.redirect)){setTimeout(function(){location.href=d.redirect;},1200);}}if(window.turnstile)turnstile.reset();})
.catch(function(){show(false,errFb);})
.then(function(){b.disabled=false;b.textContent=lbl;});});})();
</script>
</div>
EOT_X;

function readme(array $c): string {
    $dl = $c['delivery'];
    $r = "# Contact Form\n\nGenerated by Contact Form Wizard — zero dependencies, no SMTP server required.\n\n";
    $r .= "## Security First (Setup File)\n- **Safest:** Run the wizard on your computer (`php -S localhost:8000`) and upload only the generated bundle.\n- **If uploaded live:** Rename `setup.php` to a random filename (12+ chars with letters and numbers, e.g. `setup-8k3p2x.php`) before uploading, and delete it immediately after downloading your bundle.\n\n";
    $r .= "## Install\n";
    if ($dl === 'web3forms') {
        return $r . "1. Upload `index.html` and `contact.css` (e.g. to GitHub Pages), or paste `embed-snippet.html` into an existing page and keep `contact.css` beside it.\n2. Verify your recipient address in the Web3Forms dashboard.\n\n> Note: Static HTML bakes your fields, header, footer, and links directly into `index.html` (no PHP runtime). PHP protections (CSRF, signed timer, rate limiting, AJAX toast) cannot run in static HTML.\n";
    }
    $r .= "1. Upload all generated files (keep the `storage/` folder and dotfiles like `.htaccess` and `.gitignore`) to your PHP 8.1+ host. Do **not** upload `setup*.php`.\n2. Open `contact.php` (standalone page with live header, footer, links, and light/dark theme toggle), or embed inside any PHP page on the same site using `include 'embed-snippet.php';` (bare form card only — call `session_start()` before any HTML output).\n3. Never commit `config.php` or `storage/` (`.gitignore` already excludes them).\n4. **Best practice:** Move `config.php` and `storage/` outside the public web root and update their paths in `send.php`" . ($dl === 'sqlite' ? ', `inbox.php`' : '') . ", `contact.php`, and `embed-snippet.php`.\n\n";
    $r .= "## Edit Anytime in `config.php`\n`contact.php`, `embed-snippet.php`, and `send.php` all read **live from `config.php`** on every request. You can edit any of these values directly without re-running `setup.php`:\n- Form: `title`, `button`, `subject`, `success`, `error`, `redirect`, `fields`\n- Header & footer: `show_header`, `site_name`, `site_url`, `tagline`, `header_links`, `show_footer`, `footer_text`, `footer_links`\n- Theme & color: `theme_toggle`, `default_theme` (`system`, `light`, `dark`), `accent` (`#rrggbb`)\n- Limits & filters: `global_hourly`, `global_daily`, `max_urls`, `blocked`\n\n";
    $r .= match ($dl) {
        'resend' => "## Resend API\nCreate a sending API key, add your sending domain in Resend, and publish the DNS records (SPF/DKIM).\n\n- **Important:** Resend strictly validates your configured **`from_email`** (not the visitor's Email field, which only goes into `Reply-To`).\n- `onboarding@resend.dev` only works for test emails sent to your own Resend account email. Switch to a verified domain address (e.g. `noreply@yourdomain.com`) before going live.\n",
        'brevo' => "## Brevo API\nCreate a v3 API key, verify your sender/domain (DNS), and complete account approval in Brevo. Brevo strictly validates your configured **`from_email`** (the visitor's Email field only goes into `Reply-To`).\n",
        'sqlite' => "## SQLite Inbox + Telegram Ping\nMessages stay in `storage/messages.sqlite` and are read in password-protected `inbox.php` (per-IP-hash brute-force lockout, two-step delete). If enabled, Telegram only receives `New message received` — never the message content.\n",
        default => "## Server sendmail (`mail()`)\nLegacy fallback only. Running a local mail daemon/SMTP server increases attack surface and messages often land in spam without SPF/DKIM/DMARC. Prefer Resend, Brevo, or SQLite + Telegram.\n",
    };
    $r .= "\n## Cloudflare Email Routing Tip\nCloudflare Email Routing can **receive** mail for your domain, not send it. On Cloudflare's free tier, you can only forward mail to a **Cloudflare-verified destination email address**.\n";
    $r .= "\n## Deny Rules (Works at Root OR Any Subfolder; `.htaccess` Is Included)\n**Caddy**\n```caddy\n@cf_private path /config.php */config.php /config.example.php */config.example.php /storage /storage/* */storage */storage/* *.sqlite *.log\nrespond @cf_private 404\n```\n**Nginx** (place above your PHP location block)\n```nginx\nlocation ~* (?:^|/)(config(\\.example)?\\.php|storage(?:/|\$)) { return 404; }\nlocation ~* \\.(sqlite|log)\$ { return 404; }\n```\n**Verify after upload:** Open `/your-path/config.php` and `/your-path/storage/rate.json` in your browser — both must return `404`.\n\n**CSP & caching notes:**\n- When Turnstile is off, `contact.php` runs with zero `'unsafe-inline'` in both `script-src` and `style-src` using a per-request CSP nonce, and sends `Cache-Control: no-store, private` so CDNs do not cache per-visitor tokens.\n- If your server already adds a CSP or frame header (e.g. a shared `base_headers` snippet), browsers combine multiple CSP headers and enforce the stricter one.\n";
    $r .= "\n## Behind Cloudflare / Reverse Proxy\n`config.example.php` always ships with `'ip_header' => ''` for safety. Enable `'ip_header' => 'HTTP_CF_CONNECTING_IP'` **only** if your origin server locks down ports 80/443 to Cloudflare's published IP ranges (firewall or Caddy `remote_ip` matcher) or strips `CF-Connecting-IP` and `X-Forwarded-Proto` from non-Cloudflare traffic. Otherwise anyone reaching your origin directly can spoof those headers and bypass per-IP limits.\n";
    $r .= "\n## Troubleshooting `[contact-form]` Error Logs\nIf visitors see `Sorry, something went wrong. Please try again.`, check your PHP error log for lines starting with `[contact-form]`:\n\n| Log message | Likely cause & fix |\n| :--- | :--- |\n| `API HTTP 401` | Wrong or revoked Resend/Brevo API key. |\n| `API HTTP 403` | `from_email` domain not verified in Resend/Brevo, or `onboarding@resend.dev` used with another recipient. |\n| `API HTTP 422` | Invalid email field or payload rejected by the provider. |\n| `API cURL error ...` | Outbound HTTPS, DNS, or TLS issue (or CA bundle missing). |\n| `Global send cap reached` | Hourly/daily cap hit — check for spam bursts or adjust `global_hourly`/`global_daily` in `config.php`. |\n| `Honeypot triggered` | Bot (or aggressive browser autofill) filled `cf_note_ref`. Content is never logged. |\n| `Replayed form token rejected` | Same form token submitted twice (bot replay or cached tab). |\n| `Origin mismatch` | Proxy/domain mismatch between `HTTP_HOST` and browser `Origin`/`Referer`. |\n| `CSRF session token missing` | Session cookie blocked or `embed-snippet.php` included after HTML output. |\n| `Cannot open storage/rate.json` | Web server user lacks write permission on `storage/`. |\n";
    $r .= "\n## Built-In Features & Protections\nLive `config.php`-driven form/header/footer/links, light/dark theme toggle (zero-flash, respects device preference), header-safe top slide-in toast notifications (hover-pause, `Escape` to close, reduced-motion safe), scoped `.cf-*` CSS, CSRF token, strict session cookies, per-request CSP nonce, `Cache-Control: no-store`, same-origin check, autofill-resistant honeypot (`cf_note_ref`) with silent logging, single-use HMAC-signed timer bound to session CSRF (3 s to 24 h), salted-hash per-IP send limit (5/10 min, 15/day), separate bad-request flood limit (20/10 min), global hourly/daily send caps, field whitelist, safe link validation (`https://`, `http://`, or relative `/path`), UTF-8/length/type validation, link cap, blocked-word filter, header-injection stripping, `From` locked to your domain (`Reply-To` holds the visitor email), RFC 5322 quoted display names, optional Cloudflare Turnstile, and hardened security headers.\n";
    return $r;
}

function build(array $c): array {
    $dl = $c['delivery'];
    $F = ['contact.css' => cf_css($c['accent'])];
    if ($dl === 'web3forms') {
        $pageTitle = h(cf_page_title($c));
        $metaDesc = $c['tagline'] !== '' ? '<meta name="description" content="' . h($c['tagline']) . '">' : '';
        $headerHtml = cf_header_html($c);
        $footerHtml = cf_footer_html($c);
        $theme = in_array($c['default_theme'], ['system', 'light', 'dark'], true) ? $c['default_theme'] : 'system';
        $hasHeaderBar = str_contains($headerHtml, '<header ');
        $hasMinBar = (!$hasHeaderBar && str_contains($headerHtml, 'cf-topbar-min'));
        $bodyCls = 'cf-body' . ($hasHeaderBar ? ' cf-has-header' . ($c['tagline'] !== '' ? ' cf-has-tagline' : '') : ($hasMinBar ? ' cf-has-minbar' : ''));
        $F['embed-snippet.html'] = '<link rel="stylesheet" href="contact.css">' . "\n" . cf_html($c, 'static');
        $headExtra = $c['theme_toggle'] ? '<script>' . cf_theme_init_js($theme) . '</script>' : '';
        $bodyExtra = $c['theme_toggle'] ? '<script>' . cf_theme_toggle_js() . "</script>\n" : '';
        $F['index.html'] = '<!doctype html><html lang="en" class="cf-page" data-cf-theme="' . h($theme) . '"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">' . $metaDesc . '<title>' . $pageTitle . '</title><link rel="stylesheet" href="contact.css">' . $headExtra . '</head><body class="' . $bodyCls . '">' . "\n" . $headerHtml . '<main class="cf-main">' . "\n" . cf_html($c, 'static') . "</main>\n" . $footerHtml . $bodyExtra . '</body></html>';
    } else {
        $F['contact.php'] = T_CONTACT;
        $F['embed-snippet.php'] = T_SNIP . "\n";
        $be = ($dl === 'resend' || $dl === 'brevo' ? BE_API . "\n" : '') . constant('BE_' . strtoupper($dl));
        $F['send.php'] = str_replace('//__BACKEND__', $be, T_SEND);
        if ($dl === 'sqlite') $F['inbox.php'] = T_INBOX;
        $F['config.php'] = "<?php\n// PRIVATE: never commit or expose this file.\nreturn " . var_export($c, true) . ";\n";
        $ex = $c;
        $ex['to'] = 'you@yourdomain.com';
        $ex['from_email'] = 'noreply@yourdomain.com';
        $ex['from_name'] = 'Your Website';
        $ex['site_name'] = 'Your Website';
        $ex['site_url'] = 'https://yourdomain.com';
        $ex['tagline'] = '';
        $ex['header_links'] = [['label' => 'Back to site', 'url' => 'https://yourdomain.com', 'new_tab' => false]];
        $ex['footer_text'] = '';
        $ex['footer_links'] = [];
        $ex['ip_header'] = '';
        foreach (['secret', 'salt', 'resend_key', 'brevo_key', 'w3f_key', 'tg_token', 'tg_chat', 'turnstile_site', 'turnstile_secret', 'inbox_hash'] as $k) {
            $ex[$k] = '';
        }
        $F['config.example.php'] = "<?php\n// Copy to config.php and fill in. Generate 'secret' and 'salt' with: bin2hex(random_bytes(32))\n// Leave 'ip_header' empty unless your server blocks direct non-Cloudflare traffic.\nreturn " . var_export($ex, true) . ";\n";
        $F['.htaccess'] = "Options -Indexes\n<FilesMatch \"^(config(\\.example)?\\.php|.*\\.(sqlite|log))\$\">\n  Require all denied\n</FilesMatch>\n";
        $F['storage/.htaccess'] = "Require all denied\n";
        $F['storage/index.php'] = "<?php http_response_code(403);\n";
    }
    $F['.gitignore'] = "config.php\nstorage/\n*.sqlite\n*.log\nsetup*.php\n";
    $F['README.md'] = readme($c);
    return $F;
}

/* ---------- AJAX actions ---------- */
if (($a = (string)($_GET['a'] ?? '')) !== '') {
    $pt = is_string($_POST['csrf'] ?? null) ? $_POST['csrf'] : '';
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || !hash_equals((string)$_SESSION['csrf'], $pt)) {
        http_response_code(403);
        jout(['error' => 'Session expired. Please reload this page.']);
    }
    if ($a === 'delete') jout(['ok' => @unlink(__FILE__)]);
    $rawD = is_string($_POST['d'] ?? null) ? $_POST['d'] : '';
    if (strlen($rawD) > 131072) jout(['error' => 'Configuration payload too large.']);
    $d = json_decode($rawD, true);
    if (!is_array($d)) jout(['error' => 'Bad data.']);
    $c = norm($d, $err);
    if ($a === 'preview') {
        $theme = in_array($c['default_theme'], ['system', 'light', 'dark'], true) ? $c['default_theme'] : 'system';
        $pvHtml = '<div class="pv-frame"><div class="cf-scope" data-cf-theme="' . h($theme) . '">'
            . cf_header_html($c)
            . '<div class="cf-main">' . cf_html($c, 'preview') . '</div>'
            . cf_footer_html($c)
            . '</div></div>';
        jout(['html' => $pvHtml, 'css' => cf_css($c['accent'])]);
    }
    if ($err) {
        if ($a === 'zip') shell('Error', '<h1>Could not build ZIP</h1><p>' . h($err) . '</p>');
        jout(['error' => $err]);
    }
    $files = build($c);
    if ($a === 'files') jout(['files' => $files]);
    if ($a === 'zip') {
        if (!class_exists('ZipArchive')) shell('Error', '<h1>ZipArchive unavailable</h1><p>Use the per-file download buttons instead.</p>');
        $tmp = tempnam(sys_get_temp_dir(), 'cf');
        if ($tmp === false) shell('Error', '<h1>Temporary file error</h1><p>Use the per-file download buttons instead.</p>');
        try {
            $z = new ZipArchive();
            if ($z->open($tmp, ZipArchive::OVERWRITE) !== true) throw new RuntimeException('open failed');
            foreach ($files as $n => $t) $z->addFromString('contact-form/' . $n, $t);
            if (!$z->close()) throw new RuntimeException('close failed');
            $sz = filesize($tmp);
            if ($sz === false) throw new RuntimeException('size failed');
            header('Content-Type: application/zip');
            header('Content-Disposition: attachment; filename="contact-form.zip"');
            header('Content-Length: ' . $sz);
            readfile($tmp);
        } catch (Throwable $e) {
            shell('Error', '<h1>Could not create ZIP</h1><p>Please use the per-file download buttons instead.</p>');
        } finally {
            @unlink($tmp);
        }
        exit;
    }
    exit('Unsupported');
}

$sys = [
    'php' => PHP_VERSION,
    'php81' => PHP_VERSION_ID >= 80100,
    'mb' => extension_loaded('mbstring'),
    'curl' => function_exists('curl_init'),
    'sqlite' => extension_loaded('pdo_sqlite'),
    'zip' => class_exists('ZipArchive'),
    'mail' => function_exists('mail'),
    'local' => $local,
];
?><!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Contact Form Wizard</title><style><?= WIZ_CSS ?></style></head>
<body><main class="card"><h1>Contact Form Wizard</h1><ol class="steps" id="steps"></ol><div id="main"></div></main>
<script>
const CSRF=<?= json_encode($_SESSION['csrf']) ?>,SYS=<?= json_encode($sys) ?>;
const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const W3F_RES=['access_key','subject','redirect','botcheck','from_name','replyto','ccemail'];
const TYPES=[['text','Short text'],['email','Email address'],['tel','Phone number'],['textarea','Long message box'],['select','Dropdown menu'],['checkbox','Checkbox']];
const P={Name:{label:'Name',type:'text',required:true,max:100},Email:{label:'Email',type:'email',required:true,max:254},Phone:{label:'Phone',type:'tel',required:false,max:30},Subject:{label:'Subject',type:'text',required:true,max:150},Message:{label:'Message',type:'textarea',required:true,max:3000},Custom:{label:'New field',type:'text',required:false,max:200}};
const mk=p=>({placeholder:'',options:'',...P[p]});
const S={
 step:0,delivery:'resend',fields:[mk('Name'),mk('Email'),mk('Message')],
 title:'Contact us',button:'Send message',accent:'#2563eb',
 to:'',from_name:'',from_email:'',subject:'[Contact] New message from {name}',
 success:'',error:'',redirect:'',
 show_header:true,site_name:'',site_url:'',tagline:'',
 header_links:[{label:'Back to site',url:'',new_tab:false}],
 show_footer:true,footer_text:'',footer_links:[],
 theme_toggle:true,default_theme:'system',
 blocked:'',global_hourly:30,global_daily:90,behind_cf:false,
 ts_on:false,ts_site:'',ts_secret:'',resend_key:'',brevo_key:'',w3f_key:'',tg_token:'',tg_chat:'',inbox_pw:''
};
const D={
 resend:['Resend API','HTTPS API, no mail server on your box. Needs a Resend account, API key, and verified sending domain (DNS records).'],
 brevo:['Brevo API','HTTPS API, no mail server on your box. Needs a v3 API key, validated sender/domain (DNS), and account approval.'],
 web3forms:['Web3Forms (static HTML)','No PHP needed—ideal for GitHub Pages. Values are baked into index.html, and PHP protections (CSRF, rate limit, timer, AJAX toast) cannot run.'],
 sqlite:['SQLite + Telegram ping','No email. Messages are saved in a protected SQLite file and read in password-protected inbox.php. Telegram only sends “New message received”.'],
 sendmail:['Server sendmail / PHP mail()','Legacy fallback. Needs a local mail daemon, which expands attack surface and often lands in spam without SPF/DKIM/DMARC. Prefer an API option.']
};
const NAMES=['Check','Fields','Delivery','Header & Footer','Settings','Build'];
const inp=(k,l,t='text',p='',n='')=>`<label>${l}<input type="${t}" data-k="${k}" value="${esc(S[k])}" placeholder="${esc(p)}" autocomplete="off"></label>${n?`<small>${n}</small>`:''}`;
const chk=(k,l,n='')=>`<label class="ck"><input type="checkbox" data-k="${k}" ${S[k]?'checked':''}> ${l}</label>${n?`<small>${n}</small>`:''}`;
const sel=(k,l,opts)=>`<label>${l}<select data-k="${k}">${opts.map(([v,t])=>`<option value="${v}" ${S[k]===v?'selected':''}>${t}</option>`).join('')}</select></label>`;
const ok=(b,t)=>`<li class="${b?'y':'n'}">${b?'✔':'✖'} ${t}</li>`;
const cfTip='<p class="note info"><b>Cloudflare Email Routing tip:</b> Cloudflare Email Routing can <i>receive</i> mail for your domain, not send it. On Cloudflare’s free tier, only a <b>Cloudflare-verified destination email address</b> can receive forwarded mail.</p>';
const prevCol=()=>`<div class="pv-col"><h3>Live preview</h3><div id="pv"><p class="pv-loading">Loading preview…</p></div>${S.delivery!=='web3forms'?'<div class="pv-btns"><button type="button" class="b2 sm" data-act="pv_ok">Preview success toast</button><button type="button" class="b2 sm" data-act="pv_err">Preview error toast</button></div>':''}</div>`;
function fromWarnHtml(){
 const dl=S.delivery,fe=String(S.from_email||'').trim().toLowerCase();
 if(dl==='resend'&&fe.endsWith('@resend.dev'))return '<p class="note"><b>Resend test sender detected:</b> <code>'+esc(fe)+'</code> only delivers to your own Resend account email. Verify your domain in Resend and switch to an address on it (e.g. <code>noreply@yourdomain.com</code>) before going live.</p>';
 if((dl==='resend'||dl==='brevo')&&/@(gmail|googlemail|yahoo|outlook|hotmail|live|icloud)\.[a-z.]+$/.test(fe))return '<p class="note"><b>Heads-up:</b> '+(dl==='resend'?'Resend':'Brevo')+' rejects unverified free-mail domains like <code>'+esc(fe.split('@')[1]||'')+'</code> as the “From” address. Use an address on a domain you verified with DNS records.</p>';
 return '';
}
function updateFromWarn(){const el=document.getElementById('from_warn');if(el)el.innerHTML=fromWarnHtml();}
function slugs(){
 const seen={},isW=S.delivery==='web3forms',out=[];
 for(const f of S.fields){
  const lbl=String(f.label||'').trim();if(!lbl)continue;
  let s=lbl.toLowerCase().replace(/[^a-z0-9]+/g,'_').replace(/^_+|_+$/g,'')||'field';
  if(s.startsWith('cf_'))s='f'+s;
  if(isW&&W3F_RES.includes(s))s='user_'+s;
  let n=s,i=2;while(seen[n])n=s+'_'+i++;seen[n]=1;out.push('{'+n+'}');
 }
 return out;
}
function extWarn(dl){
 if((dl==='resend'||dl==='brevo')&&!SYS.curl)return '<p class="note">Heads-up: PHP <code>cURL</code> is missing on this server. That is fine if you are building here to upload to a host that has <code>cURL</code>.</p>';
 if(dl==='sqlite'&&!SYS.sqlite)return '<p class="note">Heads-up: <code>PDO SQLite</code> is missing on this server. That is fine if you are building here to upload to a host that has it.</p>';
 if(dl==='sendmail'&&!SYS.mail)return '<p class="note">Heads-up: <code>mail()</code> is unavailable on this server.</p>';
 return '';
}
function linkEditor(listKey,items,heading,addLbl,pfx,phLbl){
 return `<p class="lnks-head">${heading}</p>`+
  items.map((lk,i)=>`<div class="lnk"><div class="fld-grid"><label>Link text<input type="text" data-list="${listKey}" data-i="${i}" data-k="label" value="${esc(lk.label)}" placeholder="${esc(phLbl)}" maxlength="60" autocomplete="off"></label><label>Link URL<input type="text" data-list="${listKey}" data-i="${i}" data-k="url" value="${esc(lk.url)}" placeholder="https://yourdomain.com or /" maxlength="500" autocomplete="off"></label></div><div class="r"><label class="ck"><input type="checkbox" data-list="${listKey}" data-i="${i}" data-k="new_tab" ${lk.new_tab?'checked':''}> Open in new tab</label><span><button type="button" class="b2 sm" data-act="${pfx}_up" data-i="${i}" aria-label="Move up">↑</button><button type="button" class="b2 sm" data-act="${pfx}_dn" data-i="${i}" aria-label="Move down">↓</button><button type="button" class="b2 sm" data-act="${pfx}_rm" data-i="${i}">Remove</button></span></div></div>`).join('')+
  (items.length<8?`<p><button type="button" class="b2 sm" data-act="${pfx}_add">+ ${addLbl}</button></p>`:'<small>Maximum of 8 links reached.</small>')+
  '<small>Links with an empty URL are skipped. Allows <code>https://</code>, <code>http://</code>, or relative <code>/path</code>.</small>';
}
function fieldCard(f,i){
 const showInputOpts=['text','email','tel','textarea'].includes(f.type);
 return `<div class="fld">`+
  `<div class="fld-grid">`+
  `<label>Field label<input type="text" data-list="fields" data-i="${i}" data-k="label" value="${esc(f.label)}" placeholder="e.g. Your name" maxlength="80" autocomplete="off"></label>`+
  `<label>Field type<select data-list="fields" data-i="${i}" data-k="type">${TYPES.map(([v,t])=>`<option value="${v}" ${v===f.type?'selected':''}>${t}</option>`).join('')}</select></label>`+
  `</div>`+
  (showInputOpts?`<div class="fld-grid"><label>Placeholder text (optional)<input type="text" data-list="fields" data-i="${i}" data-k="placeholder" value="${esc(f.placeholder)}" placeholder="Hint shown inside box" maxlength="100" autocomplete="off"></label><label>Max characters<input type="number" min="1" max="5000" data-list="fields" data-i="${i}" data-k="max" value="${esc(f.max)}"></label></div>`:'')+
  (f.type==='select'?`<div class="fld-opts"><label>Dropdown options (one per line)<textarea data-list="fields" data-i="${i}" data-k="options" rows="3" placeholder="General question&#10;Support&#10;Business inquiry">${esc(f.options)}</textarea></label></div>`:'')+
  `<div class="r"><label class="ck"><input type="checkbox" data-list="fields" data-i="${i}" data-k="required" ${f.required?'checked':''}> Required</label><span><button type="button" class="b2 sm" data-act="up" data-i="${i}" aria-label="Move up">↑</button><button type="button" class="b2 sm" data-act="dn" data-i="${i}" aria-label="Move down">↓</button><button type="button" class="b2 sm" data-act="rm" data-i="${i}">Remove</button></span></div>`+
  `</div>`;
}
function view(){
 if(S.step===0)return `<h2>Welcome</h2><p>Build a hardened, dependency-free, SMTP-free contact form in six quick steps. Nothing leaves this server.</p><ul class="chk">${ok(SYS.php81,'PHP '+esc(SYS.php)+' (8.1+ recommended)')}${ok(SYS.mb,'mbstring (proper UTF-8 &amp; sendmail subject encoding)')}${ok(SYS.curl,'cURL (Resend, Brevo, Telegram, Turnstile)')}${ok(SYS.sqlite,'PDO SQLite (SQLite + Telegram option)')}${ok(SYS.zip,'ZipArchive (one-click .zip; otherwise per-file download)')}${ok(SYS.mail,'mail() (legacy sendmail option)')}</ul>${SYS.local?'<p class="note good">Running on localhost: the safest place for this wizard.</p>':'<p class="note">Running on a live server. Finish quickly, download your bundle, then delete this setup file.</p>'}`;
 if(S.step===1)return `<div class="grid"><div><h2>Form fields</h2><p class="hint">Add, reorder, or customize the boxes visitors fill out. Everything stays editable in <code>config.php</code> later.</p>${S.fields.map((f,i)=>fieldCard(f,i)).join('')}<p>Add field: ${Object.keys(P).map(p=>`<button type="button" class="b2 sm" data-act="add" data-p="${p}">${p}</button>`).join('')}</p></div>${prevCol()}</div>`;
 if(S.step===2){const dl=S.delivery;return `<h2>How should messages arrive?</h2>${Object.entries(D).map(([k,v])=>`<div class="opt"><label class="ck"><input type="radio" name="dl" data-k="delivery" value="${k}" ${dl===k?'checked':''}> <b>${v[0]}</b></label><small>${v[1]}</small></div>`).join('')}<p class="note">Raw SMTP is deliberately not offered: no mail daemon or SMTP credentials on your server means one less target for attackers.</p>${cfTip}${extWarn(dl)}${{resend:inp('resend_key','Resend API key','password'),brevo:inp('brevo_key','Brevo v3 API key','password'),web3forms:inp('w3f_key','Web3Forms access key (public by design)'),sqlite:inp('inbox_pw','Inbox password (10+ characters)','password')+inp('tg_token','Telegram bot token (optional, format: 12345:ABC…)','password')+inp('tg_chat','Telegram chat ID (optional, numeric or @channel)'),sendmail:''}[dl]}`;}
 if(S.step===3)return `<div class="grid"><div><h2>Header, footer &amp; theme</h2><p class="hint">Applies to standalone <code>contact.php</code> / <code>index.html</code> only. <code>embed-snippet.php</code> stays bare so it drops cleanly into any template.</p>`+
  `<div class="grp"><h3>Header bar</h3>`+
  chk('show_header','Show header bar')+
  (S.show_header?inp('site_name','Site name (optional)','text','My Website')+inp('site_url','Site name link URL (optional)','text','https://yourdomain.com or /','Makes the site name clickable. Leave blank for plain text.')+inp('tagline','Short intro line (optional)','text','Questions or feedback? Drop a note below.')+linkEditor('header_links',S.header_links,'Header links','Add header link','h','Back to site'):'')+
  `</div>`+
  `<div class="grp"><h3>Footer</h3>`+
  chk('show_footer','Show footer')+
  (S.show_footer?inp('footer_text','Footer text (optional)','text','© 2026 My Website · No raw IPs stored · No tracking cookies.')+linkEditor('footer_links',S.footer_links,'Footer links','Add footer link','f','Privacy Policy'):'')+
  `</div>`+
  `<div class="grp"><h3>Appearance &amp; theme</h3>`+
  `<label>Accent color<input type="color" data-k="accent" value="${esc(S.accent)}"></label>`+
  chk('theme_toggle','Add light / dark theme button','Saves visitor choice in localStorage with zero flash on load.')+
  sel('default_theme','Default theme',[['system','Match visitor device'],['light','Light'],['dark','Dark']])+
  `</div></div>${prevCol()}</div>`;
 if(S.step===4){const dl=S.delivery,m=['resend','brevo','sendmail'].includes(dl),toks=slugs();const fromTip=dl==='resend'?'<p class="note info"><b>Resend “From” rule:</b> Resend strictly checks your <b>“From” address</b> below—not the visitor’s Email field (that only goes into <code>Reply-To</code>). Use <code>onboarding@resend.dev</code> only to test sending to your own Resend account email; verify your domain for real use.</p>':(dl==='brevo'?'<p class="note info"><b>Brevo “From” rule:</b> Brevo strictly checks your <b>“From” address</b> below (the visitor’s Email only goes into <code>Reply-To</code>). It must match a verified sender or domain in Brevo.</p>':'');return `<div class="grid"><div><h2>Email &amp; form settings</h2><div class="grp"><h3>Messages &amp; email</h3>${inp('title','Form title')}${m?inp('to','“To” address (receives messages)','email','you@yourdomain.com','If forwarding via free Cloudflare Email Routing, use a Cloudflare-verified destination email.')+inp('from_name','“From” name','text','My Website')+fromTip+inp('from_email','“From” address (must be verified on your own domain)','email','noreply@yourdomain.com')+`<div id="from_warn">${fromWarnHtml()}</div>`:''}${inp('subject','Subject template','text','','Available placeholders: '+(toks.length?toks.join(', '):'add fields first')+'. Placeholders are stripped for Web3Forms.')}${inp('success','Success message','text','Thank you! Your message has been sent.')}${inp('error','Error message','text','Sorry, something went wrong. Please try again.')}${inp('redirect','Thank-you redirect URL (optional)','url','https://yourdomain.com/thanks')}${inp('button','Button text')}</div>`+(dl!=='web3forms'?`<div class="grp"><h3>Spam protection &amp; limits</h3>${inp('blocked','Blocked words (comma separated, optional)')}${inp('global_hourly','Global hourly send cap','number','30','Max total sends across all visitors per hour.')}${inp('global_daily','Global daily send cap','number','90','Set just below your email provider’s daily quota so spam bursts cannot exhaust it.')}${chk('behind_cf','Site is behind Cloudflare (trust CF-Connecting-IP &amp; X-Forwarded-Proto)','Only enable if your server firewall/Caddy locks origin traffic to Cloudflare IPs (or strips those headers from direct traffic). Otherwise attackers can spoof them and bypass per-IP limits.')}${chk('ts_on','Add Cloudflare Turnstile (loads a Cloudflare script)')}${S.ts_on?inp('ts_site','Turnstile site key')+inp('ts_secret','Turnstile secret key','password'):''}</div>`:'')+`</div>${prevCol()}</div>`;}
 const hActive=S.header_links.filter(l=>String(l.url||'').trim()!=='').length;
 const fActive=S.footer_links.filter(l=>String(l.url||'').trim()!=='').length;
 return `<h2>Build &amp; download</h2><p>Provider: <b>${esc(D[S.delivery][0])}</b> · <b>${S.fields.length}</b> field${S.fields.length===1?'':'s'} · Header: <b>${S.show_header?'On ('+hActive+' link'+(hActive===1?'':'s')+')':'Off'}</b> · Footer: <b>${S.show_footer?'On ('+fActive+' link'+(fActive===1?'':'s')+')':'Off'}</b> · Theme toggle: <b>${S.theme_toggle?'On':'Off'}</b>.</p>${S.delivery!=='web3forms'?'<p class="note info">All text, links, fields, theme settings, and limits are read <b>live from <code>config.php</code></b>, so you can edit them anytime without re-running this wizard.</p>':''}<button type="button" data-act="build">Build my bundle</button><div id="out"></div>`;
}
function render(){
 document.getElementById('steps').innerHTML=NAMES.map((n,i)=>`<li class="${i===S.step?'on':''}">${i+1}. ${n}</li>`).join('');
 document.getElementById('main').innerHTML=view()+`<div class="nav">${S.step?'<button type="button" class="b2" data-act="back">Back</button>':'<span></span>'}${S.step<NAMES.length-1?'<button type="button" data-act="next">Next</button>':''}</div>`;
 pv(0);scrollTo(0,0);
}
async function post(a){
 const f=new FormData();f.append('csrf',CSRF);f.append('d',JSON.stringify(S));
 try{
  const res=await fetch('?a='+encodeURIComponent(a),{method:'POST',body:f});
  const txt=await res.text();
  if(!res.ok){
   try{const j=JSON.parse(txt);if(j&&j.error)return j;}catch{}
   return {error:res.status===403?'Session expired. Please reload this page.':'Server error (HTTP '+res.status+').'};
  }
  return JSON.parse(txt);
 }catch{return {error:'Request failed. Please check your connection and try again.'};}
}
let tm,pvToastTm;
function pvShowToast(ok){
 const t=document.querySelector('#pv .cf-toast');if(!t)return;
 const tx=t.querySelector('.cf-toast-text');
 t.setAttribute('role',ok?'status':'alert');
 t.setAttribute('aria-live',ok?'polite':'assertive');
 tx.textContent=ok?(S.success||'Thank you! Your message has been sent.'):(S.error||'Sorry, something went wrong. Please try again.');
 t.classList.remove('is-open','cf-toast-ok','cf-toast-err');
 t.classList.add(ok?'cf-toast-ok':'cf-toast-err');
 void t.offsetWidth;
 t.classList.add('is-open');
 t.setAttribute('aria-hidden','false');
 clearTimeout(pvToastTm);
 pvToastTm=setTimeout(()=>{t.classList.remove('is-open');t.setAttribute('aria-hidden','true');},ok?6000:8000);
}
function pv(delay=200){
 clearTimeout(tm);
 tm=setTimeout(async()=>{
  const b=document.getElementById('pv');if(!b)return;
  const r=await post('preview');
  if(!document.getElementById('pv'))return;
  if(r.error){b.innerHTML='<p class="note warn">Preview unavailable: '+esc(r.error)+'</p>';return;}
  b.innerHTML='<style>'+r.css+'</style>'+r.html;
  const sc=b.querySelector('.cf-scope');
  const frm=b.querySelector('form');if(frm)frm.addEventListener('submit',e=>e.preventDefault());
  const tb=b.querySelector('[data-cf-theme-toggle]');
  if(tb&&sc){
   const isD=()=>{const a=sc.getAttribute('data-cf-theme');return a==='dark'||(a==='system'&&window.matchMedia&&window.matchMedia('(prefers-color-scheme: dark)').matches);};
   tb.setAttribute('aria-pressed',isD()?'true':'false');
   tb.addEventListener('click',()=>{const n=isD()?'light':'dark';sc.setAttribute('data-cf-theme',n);tb.setAttribute('aria-pressed',n==='dark'?'true':'false');});
  }
  const cl=b.querySelector('.cf-toast-close');
  if(cl)cl.addEventListener('click',()=>{clearTimeout(pvToastTm);const t=b.querySelector('.cf-toast');if(t){t.classList.remove('is-open');t.setAttribute('aria-hidden','true');}});
 },delay);
}
function dlFile(n,t){
 const u=URL.createObjectURL(new Blob([t],{type:'text/plain;charset=utf-8'}));
 const a=document.createElement('a');a.href=u;a.download=n.split('/').pop();
 document.body.appendChild(a);a.click();a.remove();
 setTimeout(()=>URL.revokeObjectURL(u),1000);
}
function onField(e){
 const t=e.target,k=t.dataset.k;if(!k)return;
 const v=t.type==='checkbox'?t.checked:t.value;
 if(t.dataset.list&&t.dataset.i!==undefined)S[t.dataset.list][+t.dataset.i][k]=v;
 else S[k]=v;
 if(['delivery','ts_on','type','show_header','show_footer'].includes(k))render();
 else{if(k==='from_email')updateFromWarn();pv(e.type==='change'?0:200);}
}
document.addEventListener('input',e=>{if(!['radio','checkbox','select-one'].includes(e.target.type))onField(e);});
document.addEventListener('change',e=>{if(['radio','checkbox','select-one'].includes(e.target.type))onField(e);});
document.addEventListener('click',async e=>{
 const b=e.target.closest('[data-act]');if(!b)return;
 const a=b.dataset.act,i=+b.dataset.i,F=S.fields,HL=S.header_links,FL=S.footer_links;
 if(a==='next'){S.step++;render();}
 else if(a==='back'){S.step--;render();}
 else if(a==='add'){if(F.length<15)F.push(mk(b.dataset.p));render();}
 else if(a==='rm'){F.splice(i,1);render();}
 else if(a==='up'&&i>0){[F[i-1],F[i]]=[F[i],F[i-1]];render();}
 else if(a==='dn'&&i<F.length-1){[F[i+1],F[i]]=[F[i],F[i+1]];render();}
 else if(a==='h_add'){if(HL.length<8)HL.push({label:'',url:'',new_tab:false});render();}
 else if(a==='h_rm'){HL.splice(i,1);render();}
 else if(a==='h_up'&&i>0){[HL[i-1],HL[i]]=[HL[i],HL[i-1]];render();}
 else if(a==='h_dn'&&i<HL.length-1){[HL[i+1],HL[i]]=[HL[i],HL[i+1]];render();}
 else if(a==='f_add'){if(FL.length<8)FL.push({label:'',url:'',new_tab:false});render();}
 else if(a==='f_rm'){FL.splice(i,1);render();}
 else if(a==='f_up'&&i>0){[FL[i-1],FL[i]]=[FL[i],FL[i-1]];render();}
 else if(a==='f_dn'&&i<FL.length-1){[FL[i+1],FL[i]]=[FL[i],FL[i+1]];render();}
 else if(a==='pv_ok')pvShowToast(true);
 else if(a==='pv_err')pvShowToast(false);
 else if(a==='build'){
  const o=document.getElementById('out');o.textContent='Building…';
  const r=await post('files');
  if(r.error){o.innerHTML='<p class="note warn">'+esc(r.error)+'</p>';return;}
  window.FILES=r.files;
  o.innerHTML='<h3>Your files</h3>'+
   (SYS.zip?'<p><button type="button" data-act="zip">Download contact-form.zip</button></p>':'<p class="note">ZipArchive is unavailable: download each file below and keep the folder structure (create the <code>storage/</code> folder).</p>')+
   Object.keys(r.files).map((n,idx)=>{
    const sub=n.includes('/')?' <span class="hint">(save inside '+esc(n.split('/')[0]+'/)')+'</span>':'';
    const dot=n.split('/').pop().startsWith('.')?' <span class="hint">(keep leading dot)</span>':'';
    return `<details><summary>${esc(n)}${sub}${dot}</summary><textarea id="ft_${idx}" readonly rows="8">${esc(r.files[n])}</textarea><p><button type="button" class="b2 sm" data-act="dl" data-n="${esc(n)}">Download</button><button type="button" class="b2 sm" data-act="cp" data-t="ft_${idx}" data-n="${esc(n)}">Copy</button></p></details>`;
   }).join('')+
   '<h3>Finish</h3><p>Upload your files (keep dotfiles and <code>storage/</code>), then remove this setup file from the server.</p><label class="ck"><input type="checkbox" id="cd"> I have downloaded my files</label><p><button type="button" class="b2" data-act="del">Delete this setup file now</button></p><p id="dm"></p>';
 }
 else if(a==='dl')dlFile(b.dataset.n,window.FILES[b.dataset.n]);
 else if(a==='cp'){
  const ta=document.getElementById(b.dataset.t);
  try{await navigator.clipboard.writeText(window.FILES[b.dataset.n]);b.textContent='Copied!';}
  catch{if(ta)ta.select();b.textContent='Selected (press Ctrl+C)';}
  setTimeout(()=>{b.textContent='Copy';},1500);
 }
 else if(a==='zip'){
  const f=document.createElement('form');f.method='post';f.action='?a=zip';
  for(const [k,v] of [['csrf',CSRF],['d',JSON.stringify(S)]]){
   const x=document.createElement('input');x.type='hidden';x.name=k;x.value=v;f.appendChild(x);
  }
  document.body.appendChild(f);f.submit();f.remove();
 }
 else if(a==='del'){
  if(!document.getElementById('cd').checked){document.getElementById('dm').textContent='Tick the confirmation first.';return;}
  const r=await post('delete');
  document.getElementById('dm').textContent=r.ok?'Deleted. You are done!':'Could not delete automatically. Please delete this file manually.';
 }
});
render();
</script></body></html>