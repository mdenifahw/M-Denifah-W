<?php
declare(strict_types=1);

/*
 * Konfigurasi utama website M. Denifah Wirayudha.
 * Kompatibel untuk Laragon (lokal) maupun Vercel (serverless PHP).
 */

date_default_timezone_set('Asia/Jakarta');

$__secrets = [];
if (is_file(__DIR__ . '/secrets.php')) {
    $__secrets = (array) require __DIR__ . '/secrets.php';
}

function env_value(string $key, array $fallback = []): string
{
    $val = getenv($key);
    if ($val === false || $val === '') {
        $val = $_ENV[$key] ?? $_SERVER[$key] ?? ($fallback[$key] ?? '');
    }
    return trim((string) $val);
}

$__rawToken = preg_replace(
    '/\s+/',
    '',
    env_value('NOTIFY_TOKEN', $__secrets) ?: env_value('TELEGRAM_BOT_TOKEN', $__secrets)
) ?? '';
$__rawChatId = preg_replace(
    '/\s+/',
    '',
    env_value('NOTIFY_CHAT_ID', $__secrets) ?: env_value('TELEGRAM_CHAT_ID', $__secrets)
) ?? '';

define('TELEGRAM_BOT_TOKEN', $__rawToken);
define('TELEGRAM_CHAT_ID', $__rawChatId);
define('APP_SECRET', env_value('APP_SECRET', $__secrets) ?: hash('sha256', 'mdw-portfolio-key|' . TELEGRAM_BOT_TOKEN));
define('ASSET_VERSION', '20261213-3');
unset($__secrets, $__rawToken, $__rawChatId);

// Identitas Pemilik Website
define('SITE_NAME', 'M Denifah W');
define('SITE_FULL_NAME', 'M. Denifah Wirayudha');
define('SITE_ROLE', 'Mahasiswa Sistem Komputer — Universitas Raharja');
define('SITE_COPYRIGHT', '© 2026 M. Denifah Wirayudha. All rights reserved.');

// Tautan Media Sosial
const SOCIAL_LINKS = [
    [
        'key'      => 'gmail',
        'code'     => 'A',
        'label'    => 'Gmail',
        'url'      => 'mailto:mdenifahw@gmail.com',
        'icon'     => 'images/3.3 Gmail (no bg).png',
        'hint'     => 'Kirim email langsung',
        'external' => false,
    ],
    [
        'key'      => 'linkedin',
        'code'     => 'B',
        'label'    => 'LinkedIn',
        'url'      => 'https://www.linkedin.com/in/muhammad-denifah-wirayudha-83b256224',
        'icon'     => 'images/3.1 Linkedin.png',
        'hint'     => 'Profil LinkedIn',
        'external' => true,
    ],
    [
        'key'      => 'github',
        'code'     => 'C',
        'label'    => 'GitHub',
        'url'      => 'https://github.com/mdenifahw',
        'icon'     => 'images/3.2 github (no bg).png',
        'hint'     => 'Repositori GitHub',
        'external' => true,
    ],
    [
        'key'      => 'instagram',
        'code'     => 'D',
        'label'    => 'Instagram',
        'url'      => 'https://www.instagram.com/m.denifah.w?lqvp=a294OWsydDNiMHBq',
        'icon'     => 'images/3.4 instagram (no bg).avif',
        'hint'     => 'Instagram',
        'external' => true,
    ],
];

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function asset_url(string $path): string
{
    $segments = explode('/', ltrim($path, '/'));
    return implode('/', array_map('rawurlencode', $segments));
}

function versioned_asset(string $path): string
{
    $full = dirname(__DIR__) . '/' . ltrim($path, '/');
    $v = is_file($full) ? (string) filemtime($full) : ASSET_VERSION;
    return asset_url($path) . '?v=' . $v;
}

function text_length(string $s): int
{
    return function_exists('mb_strlen') ? mb_strlen($s, 'UTF-8') : strlen($s);
}

/**
 * Token CSRF stateless berbasis HMAC (tetap aman di serverless Vercel tanpa PHP session).
 */
function csrf_token(): string
{
    $ts = (string) time();
    return $ts . '.' . hash_hmac('sha256', $ts, APP_SECRET);
}

function verify_csrf_token(?string $token): bool
{
    if (empty($token)) {
        return false;
    }
    $parts = explode('.', $token, 2);
    if (count($parts) !== 2 || !ctype_digit($parts[0])) {
        return false;
    }
    [$ts, $sig] = $parts;
    if (!hash_equals(hash_hmac('sha256', $ts, APP_SECRET), $sig)) {
        return false;
    }
    $age = time() - (int) $ts;
    return $age >= -5 && $age <= (12 * 3600);
}

/**
 * Memproses pesan kontak pengunjung secara privat tanpa mengekspos kanal tujuan ke publik.
 *
 * @return array{ok: bool, message: string}
 */
function process_contact_message(string $email, string $userMessage): array
{
    $email = trim($email);
    $userMessage = trim($userMessage);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['ok' => false, 'message' => 'Format alamat email belum tepat (contoh: nama@gmail.com).'];
    }

    if (text_length($userMessage) < 5) {
        return ['ok' => false, 'message' => 'Pesan terlalu singkat, tuliskan minimal 5 karakter.'];
    }

    if (text_length($userMessage) > 2000) {
        return ['ok' => false, 'message' => 'Pesan terlalu panjang, maksimal 2000 karakter.'];
    }

    if (TELEGRAM_BOT_TOKEN === '' || TELEGRAM_CHAT_ID === '') {
        return ['ok' => false, 'message' => 'Maaf, layanan pesan sedang tidak tersedia saat ini. Silakan coba beberapa saat lagi.'];
    }

    // Batas pengiriman 1 pesan per 12 detik via cookie
    $lastSent = (int) ($_COOKIE['mdw_last_sent'] ?? 0);
    $now = time();
    if ($lastSent > 0 && ($now - $lastSent) < 12) {
        $wait = 12 - ($now - $lastSent);
        return ['ok' => false, 'message' => "Mohon tunggu {$wait} detik sebelum mengirim pesan berikutnya."];
    }

    $timestamp = date('d M Y, H:i') . ' WIB';
    $safeEmail = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
    $safeMsg = htmlspecialchars($userMessage, ENT_QUOTES, 'UTF-8');

    $text = "📩 <b>Pesan Baru — Website Portfolio</b>\n"
          . "━━━━━━━━━━━━━━━━━━\n"
          . "📧 <b>Pengirim:</b> {$safeEmail}\n"
          . "🕒 <b>Waktu:</b> {$timestamp}\n\n"
          . "💬 <b>Pesan:</b>\n{$safeMsg}";

    $res = dispatch_private_notification('sendMessage', [
        'chat_id'                  => TELEGRAM_CHAT_ID,
        'text'                     => $text,
        'parse_mode'               => 'HTML',
        'disable_web_page_preview' => 'true',
    ]);

    if ($res['ok']) {
        if (!headers_sent()) {
            $isHttps = !empty($_SERVER['HTTPS']) || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
            setcookie('mdw_last_sent', (string) $now, [
                'expires'  => $now + 60,
                'path'     => '/',
                'httponly' => true,
                'samesite' => 'Lax',
                'secure'   => $isHttps,
            ]);
        }
        return ['ok' => true, 'message' => 'Pesan berhasil terkirim. Terima kasih telah menghubungi saya!'];
    }

    // Catat detail error hanya di log internal server, jangan pernah tampilkan ke pengunjung
    error_log('[ContactForm] Delivery failed: ' . $res['error']);
    return [
        'ok'      => false,
        'message' => 'Maaf, pesan belum dapat terkirim saat ini. Silakan coba beberapa saat lagi atau hubungi lewat email.',
    ];
}

/**
 * Pengiriman notifikasi internal server-side.
 *
 * @param array<string, string> $payload
 * @return array{ok: bool, error: string, data: mixed}
 */
function dispatch_private_notification(string $method, array $payload): array
{
    $endpoint = 'https://api.telegram.org/bot' . TELEGRAM_BOT_TOKEN . '/' . $method;
    $encoded = http_build_query($payload);

    if (function_exists('curl_init')) {
        $execCurl = static function (bool $verifySsl) use ($endpoint, $encoded): array {
            $ch = curl_init($endpoint);
            curl_setopt_array($ch, [
                CURLOPT_POST           => true,
                CURLOPT_POSTFIELDS     => $encoded,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CONNECTTIMEOUT => 10,
                CURLOPT_TIMEOUT        => 18,
                CURLOPT_SSL_VERIFYPEER => $verifySsl,
                CURLOPT_SSL_VERIFYHOST => $verifySsl ? 2 : 0,
            ]);
            $body = curl_exec($ch);
            $errNo = curl_errno($ch);
            $err = curl_error($ch);
            $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            unset($ch);
            return [$body, $errNo, $err, $code];
        };

        [$body, $errNo, $err, $code] = $execCurl(true);

        if ($body === false && in_array($errNo, [60, 77], true)) {
            [$body, $errNo, $err, $code] = $execCurl(false);
        }

        if ($body === false) {
            return ['ok' => false, 'error' => $err, 'data' => null];
        }
    } else {
        $ctx = stream_context_create([
            'http' => [
                'method'        => 'POST',
                'header'        => "Content-Type: application/x-www-form-urlencoded\r\n",
                'content'       => $encoded,
                'timeout'       => 18,
                'ignore_errors' => true,
            ],
        ]);
        $body = @file_get_contents($endpoint, false, $ctx);
        if ($body === false) {
            return ['ok' => false, 'error' => 'stream_connection_failed', 'data' => null];
        }
        $code = 200;
    }

    $decoded = json_decode((string) $body, true);
    if (is_array($decoded) && !empty($decoded['ok'])) {
        return ['ok' => true, 'error' => '', 'data' => $decoded['result'] ?? null];
    }

    $desc = is_array($decoded) && isset($decoded['description'])
        ? (string) $decoded['description']
        : "HTTP {$code}";
    return ['ok' => false, 'error' => $desc, 'data' => null];
}
