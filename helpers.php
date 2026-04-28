<?php
/**
 * GateKeeper Helpers
 * Small utility functions used across pages.
 */

declare(strict_types=1);

/** Escape output safely (prevents XSS). */
function e(mixed $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Ensure a CSRF token exists and return it. */
function csrf_token(): string {
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Validate CSRF token on POST requests. */
function csrf_validate(): void {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        return;
    }

    $token = $_POST['csrf_token'] ?? '';
    $sessionToken = $_SESSION['csrf_token'] ?? '';

    if (!is_string($token) || $token === '' || !is_string($sessionToken) || $sessionToken === '' || !hash_equals($sessionToken, $token)) {
        http_response_code(403);
        die('Invalid CSRF token. Please refresh and try again.');
    }
}

/** Ensure upload directory exists. */
function ensure_upload_dir(string $dir = 'uploads'): void {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

/** Safer filename (keeps extension). */
function sanitize_filename(string $name): string {
    $name = basename($name);
    // Replace anything not alnum, dot, dash, underscore with underscore
    $name = preg_replace('/[^A-Za-z0-9._-]/', '_', $name) ?? 'file';
    // Prevent very long names
    return substr($name, 0, 180);
}

/**
 * Validate an uploaded image.
 * Returns: [ok(bool), error(string), ext(string), mime(string)]
 */
function validate_image_upload(array $file, int $maxBytes = 5242880): array {
    if (!isset($file['error']) || (int)$file['error'] !== UPLOAD_ERR_OK) {
        return [false, 'Upload failed.', '', ''];
    }

    if (!isset($file['size']) || (int)$file['size'] <= 0) {
        return [false, 'Empty upload.', '', ''];
    }

    if ((int)$file['size'] > $maxBytes) {
        return [false, 'Image too large (max 5MB).', '', ''];
    }

    $original = (string)($file['name'] ?? '');
    $ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));
    $allowedExt = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    if (!in_array($ext, $allowedExt, true)) {
        return [false, 'Unsupported image type. Use JPG, PNG, WEBP, or GIF.', $ext, ''];
    }

    $tmp = (string)($file['tmp_name'] ?? '');
    if ($tmp === '' || !is_uploaded_file($tmp)) {
        return [false, 'Invalid upload source.', $ext, ''];
    }

    // MIME check
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = (string)$finfo->file($tmp);
    $allowedMime = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    if (!in_array($mime, $allowedMime, true)) {
        return [false, 'File is not a valid image.', $ext, $mime];
    }

    return [true, '', $ext, $mime];
}


/**
 * Generate a stable Resident ID like GK-RES-000123
 * @param int $userId
 * @return string
 */
function generate_resident_identity(int $userId): string
{
    return 'GK-RES-' . str_pad((string)$userId, 6, '0', STR_PAD_LEFT);
}

/**
 * Generates a secure QR token for backup verification.
 * NOTE:
 * - This token should be unpredictable and unique.
 * - Used as a backup verification method (QR), while Resident ID remains primary.
 *
 * @return string 64-character hex token
 */
function generate_qr_token(): string
{
    // random_bytes(32) => 256 bits of randomness => very strong token
    return bin2hex(random_bytes(32));
}



/**
 * Check if a column exists in a table.
 * ---------------------------------------------------------
 * Why this exists:
 * - In real deployments, databases may not be updated yet.
 * - Instead of crashing with "Unknown column", we can show
 *   a friendly instruction message.
 *
 * NOTE: Uses INFORMATION_SCHEMA which works on MySQL/MariaDB.
 */
function db_column_exists(PDO $pdo, string $table, string $column): bool {
    static $cache = []; // simple in-request cache
    $key = strtolower($table . '.' . $column);
    if (isset($cache[$key])) return $cache[$key];

    $stmt = $pdo->prepare("
        SELECT COUNT(*) 
        FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = ?
          AND COLUMN_NAME = ?
    ");
    $stmt->execute([$table, $column]);
    $exists = ((int)$stmt->fetchColumn()) > 0;
    $cache[$key] = $exists;
    return $exists;
}

/**
 * Resident ID Prefix used across the system.
 * ---------------------------------------------------------
 * Primary identifier is the Resident ID (e.g. GK-RES-000123).
 * QR code is only a secondary / backup verifier.
 */
function resident_id_prefix(): string {
    return 'GK-RES-';
}

/**
 * normalize_files_array()
 *
 * Converts PHP's $_FILES array for multiple uploads into
 * a clean, iterable array.
 *
 * WHY THIS EXISTS:
 * - PHP structures multiple file uploads awkwardly.
 * - This helper makes it easy to loop over uploaded images safely.
 *
 * USED IN:
 * - admin_services.php (multiple service images)
 *
 * @param array $files
 * @return array
 */
function normalize_files_array(array $files): array
{
    $normalized = [];

    // Loop through each uploaded file index
    for ($i = 0; $i < count($files['name']); $i++) {
        // Skip empty file inputs
        if ($files['error'][$i] !== UPLOAD_ERR_OK) {
            continue;
        }

        $normalized[] = [
            'name'     => $files['name'][$i],
            'type'     => $files['type'][$i],
            'tmp_name' => $files['tmp_name'][$i],
            'error'    => $files['error'][$i],
            'size'     => $files['size'][$i],
        ];
    }

    return $normalized;
}
