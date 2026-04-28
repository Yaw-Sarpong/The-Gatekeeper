<?php
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/helpers.php';

rate_limit_or_block('contact', 8, 300); // 8 messages per 5 minutes
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}

csrf_validate();

$name    = trim((string)($_POST['name'] ?? ''));
$contact = trim((string)($_POST['contact'] ?? ''));
$msg     = trim((string)($_POST['message'] ?? ''));

// Server-side validation
if ($name === '' || $contact === '' || $msg === '') {
    http_response_code(400);
    exit('Missing fields.');
}
if (mb_strlen($name) > 80 || mb_strlen($contact) > 120 || mb_strlen($msg) > 1000) {
    http_response_code(400);
    exit('Input too long.');
}

// TODO (production):
// 1) Save to DB table: contact_messages (recommended)
// 2) Or send email via SMTP (recommended, not PHP mail())
// 3) Log IP/user agent cautiously (privacy)
// 4) Add spam protection (honeypot / turnstile) if needed

// For now: redirect back with a simple success indicator
header('Location: index.php#contact');
exit;
