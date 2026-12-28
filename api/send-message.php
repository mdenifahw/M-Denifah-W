<?php
declare(strict_types=1);

@ini_set('display_errors', '0');

require_once __DIR__ . '/../includes/config.php';

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store, max-age=0');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'ok'      => false,
        'message' => 'Metode permintaan tidak diizinkan.',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// Baca payload dari $_POST, dengan fallback php://input (urlencoded maupun JSON) untuk kompatibilitas penuh CGI/Serverless Vercel
$payload = $_POST;
if (empty($payload)) {
    $rawBody = (string) file_get_contents('php://input');
    if ($rawBody !== '') {
        $jsonBody = json_decode($rawBody, true);
        if (is_array($jsonBody)) {
            $payload = $jsonBody;
        } else {
            parse_str($rawBody, $parsedBody);
            if (is_array($parsedBody)) {
                $payload = $parsedBody;
            }
        }
    }
}

// Honeypot spam filter
$honeypot = trim((string) ($payload['website_url'] ?? ''));
if ($honeypot !== '') {
    echo json_encode([
        'ok'      => true,
        'message' => 'Pesan berhasil terkirim. Terima kasih telah menghubungi saya!',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$token = isset($payload['csrf_token']) ? (string) $payload['csrf_token'] : null;
if (!verify_csrf_token($token)) {
    http_response_code(403);
    echo json_encode([
        'ok'      => false,
        'message' => 'Sesi form sudah kedaluwarsa. Silakan muat ulang halaman dan coba lagi.',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$email = (string) ($payload['email'] ?? '');
$message = (string) ($payload['message'] ?? '');

$result = process_contact_message($email, $message);

if (!$result['ok']) {
    http_response_code(400);
}

echo json_encode($result, JSON_UNESCAPED_UNICODE);
