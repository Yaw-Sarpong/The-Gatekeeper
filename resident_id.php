<?php
/* =========================================================
   RESIDENT DIGITAL ID — GateKeeper
   ---------------------------------------------------------
   Purpose:
   - Provide an official-looking digital ID for residents
   - Primary verification: Resident ID (e.g. GK-RES-000123)
   - Secondary backup: QR Code (optional)
   ---------------------------------------------------------
   IMPORTANT:
   - This file adds UI/ID presentation only.
   - It does NOT change any existing business logic.
   - If required DB columns are missing, the page shows a
     friendly instruction instead of crashing.
   ========================================================= */

require 'db.php';
require 'helpers.php';

// Ensure user is logged in
if (empty($_SESSION['user_id'])) {
    header("Location: index.php?login=1");
    exit;
}

// Ensure this is a resident (keeps the page "Resident-only")
if (($_SESSION['role'] ?? '') !== 'resident') {
    header("Location: index.php");
    exit;
}

$user_id = (int)$_SESSION['user_id'];

// ---------- DB SCHEMA SAFETY CHECKS ----------
$needsColumns = ['resident_identity', 'resident_status'];
$missing = [];
foreach ($needsColumns as $col) {
    if (!db_column_exists($pdo, 'users', $col)) $missing[] = $col;
}

// If columns are missing, show an admin-friendly message (no fatal error)
if (!empty($missing)) {
    $missingList = implode(', ', array_map('e', $missing));
    ?>
    <!doctype html>
    <html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Resident Digital ID</title>
        <link rel="stylesheet" href="assets/css/theme.css">
        <link rel="stylesheet" href="assets/css/app_chrome.css">
    </head>
    <body>
        <?php include 'partials/app_chrome.php'; ?>
        <main class="container with-bottombar">
            <div class="card">
                <h2 style="margin:0 0 8px;">Resident Digital ID</h2>
                <p style="margin:0; color:var(--muted); line-height:1.6;">
                    Your database is missing required columns: <strong><?= $missingList ?></strong>.
                    <br><br>
                    To enable Resident Identity, run the SQL file inside:
                    <strong>/migrations/002_resident_identity.sql</strong>
                    in phpMyAdmin (SQL tab).
                </p>
            </div>
        </main>
    </body>
    </html>
    <?php
    exit;
}

// ---------- FETCH RESIDENT DATA ----------
$stmt = $pdo->prepare("
    SELECT 
        id,
        full_name,
        house_number,
        phone_number,
        profile_photo,
        resident_identity,
        resident_status,
        id_issued_at,
        resident_qr_token
    FROM users
    WHERE id = ?
    LIMIT 1
");
$stmt->execute([$user_id]);
$resident = $stmt->fetch();

if (!$resident) {
    header("Location: resident_dashboard.php");
    exit;
}

// ---------- ENSURE RESIDENT ID EXISTS (SAFE AUTO-GENERATION) ----------
/**
 * If a resident was created before the Resident ID feature existed,
 * resident_identity may be NULL. We generate it in a predictable,
 * professional format, then store it once.
 *
 * NOTE: This does not change any existing logic; it only ensures
 * the ID system has a primary identifier to display and verify.
 */
if (empty($resident['resident_identity'])) {
    $generated = resident_id_prefix() . str_pad((string)$resident['id'], 6, '0', STR_PAD_LEFT);

    $up = $pdo->prepare("
        UPDATE users
        SET resident_identity = ?, resident_status = COALESCE(resident_status,'active'), id_issued_at = COALESCE(id_issued_at, NOW())
        WHERE id = ?
    ");
    $up->execute([$generated, $resident['id']]);

    $resident['resident_identity'] = $generated;
    $resident['resident_status'] = $resident['resident_status'] ?: 'active';
}

// ---------- QR TOKEN (BACKUP) ----------
/**
 * QR is a backup verifier only.
 * If resident_qr_token column exists, show it; otherwise we can
 * simply encode resident_identity.
 */
$qrPayload = $resident['resident_identity'];
if (db_column_exists($pdo, 'users', 'resident_qr_token')) {
    if (!empty($resident['resident_qr_token'])) $qrPayload = $resident['resident_qr_token'];
}

// A simple QR image endpoint could be added later.
// For now, we render the QR as a link to verify page.
$verifyUrl = "verify_resident.php?id=" . urlencode($resident['resident_identity']);

$status = strtolower((string)($resident['resident_status'] ?? 'active'));
$statusLabel = strtoupper($status);
$statusClass = ($status === 'active') ? 'status-ok' : 'status-bad';

$photo = $resident['profile_photo'] ?? '';
$photoPath = (!empty($photo)) ? "uploads/" . basename($photo) : '';

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Resident Digital ID</title>

    <!-- Global App Theme -->
    <link rel="stylesheet" href="assets/css/theme.css">
    <link rel="stylesheet" href="assets/css/app_chrome.css">

    <style>
        /* =========================================================
           RESIDENT ID — PAGE STYLES (UI ONLY)
           ---------------------------------------------------------
           Built to feel official and readable on phones.
           ========================================================= */
        .id-wrap { display:flex; flex-direction:column; gap:14px; }
        .id-title { margin: 0; font-size: 18px; font-weight: 800; letter-spacing: .2px; }
        .id-sub { margin:0; color: var(--muted); font-size: 13px; line-height:1.5; }

        .id-card{
            padding: 16px;
            border-radius: 18px;
            border: 1px solid var(--border);
            background: linear-gradient(160deg, rgba(255,255,255,0.06), rgba(255,255,255,0.02));
            box-shadow: var(--shadow);
        }

        .id-row{ display:flex; justify-content:space-between; align-items:flex-start; gap:12px; }
        .id-number{
            font-size: 20px;
            font-weight: 900;
            letter-spacing: 1px;
            margin: 0 0 6px;
        }
        .badge{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 800;
            border: 1px solid var(--border);
            white-space: nowrap;
        }
        .status-ok{ background: rgba(22,163,74,0.18); color:#d1fae5; border-color: rgba(22,163,74,0.35); }
        .status-bad{ background: rgba(220,38,38,0.18); color:#fee2e2; border-color: rgba(220,38,38,0.35); }

        .id-person{ display:flex; gap:12px; margin-top:10px; align-items:center; }
        .avatar{
            width: 54px; height: 54px;
            border-radius: 14px;
            border: 1px solid var(--border);
            background: rgba(255,255,255,0.06);
            overflow:hidden;
            flex: 0 0 auto;
            display:flex; align-items:center; justify-content:center;
            color: var(--muted);
            font-weight: 800;
        }
        .avatar img{ width:100%; height:100%; object-fit:cover; display:block; }
        .person-meta{ line-height:1.35; }
        .person-meta .name{ font-size: 15px; font-weight: 800; margin:0; }
        .person-meta .house{ font-size: 13px; color: var(--muted); margin: 2px 0 0; }

        .qr-box{
            margin-top: 14px;
            padding: 12px;
            border-radius: 14px;
            border: 1px dashed rgba(255,255,255,0.20);
            background: rgba(255,255,255,0.04);
        }
        .qr-label{ font-size: 12px; color: var(--muted); margin: 0 0 8px; }
        .qr-link{
            display:block;
            text-decoration:none;
            padding: 12px;
            border-radius: 12px;
            background: rgba(255,255,255,0.06);
            border: 1px solid var(--border);
            font-weight: 800;
            text-align:center;
        }
        .back-btn{
            display:inline-flex; align-items:center; gap:8px;
            text-decoration:none;
            color: var(--text);
            padding: 10px 12px;
            border-radius: 14px;
            border: 1px solid var(--border);
            background: rgba(255,255,255,0.06);
            width: fit-content;
        }
    </style>
</head>
<body>
    <?php include 'partials/app_chrome.php'; ?>

    <main class="container with-bottombar">
        <div class="id-wrap">

            <!-- Back button (simple, clean) -->
            <a class="back-btn" href="resident_dashboard.php">← Back</a>

            <div class="card">
                <h1 class="id-title">Resident Digital ID</h1>
                <p class="id-sub">Primary verification uses your Resident ID. QR is a backup.</p>
            </div>

            <div class="id-card">
                <div class="id-row">
                    <div>
                        <div style="font-size:12px; color:var(--muted); font-weight:700;">RESIDENT ID</div>
                        <p class="id-number"><?= e($resident['resident_identity']) ?></p>
                    </div>
                    <span class="badge <?= $statusClass ?>"><?= e($statusLabel) ?></span>
                </div>

                <div class="id-person">
                    <div class="avatar">
                        <?php if (!empty($photoPath) && file_exists($photoPath)): ?>
                            <img src="<?= e($photoPath) ?>" alt="Resident Photo">
                        <?php else: ?>
                            <?= e(strtoupper(substr((string)$resident['full_name'], 0, 1))) ?>
                        <?php endif; ?>
                    </div>

                    <div class="person-meta">
                        <p class="name"><?= e($resident['full_name']) ?></p>
                        <p class="house">House / Block: <?= e($resident['house_number'] ?? '—') ?></p>
                    </div>
                </div>

                <div class="qr-box">
                    <p class="qr-label">QR (Secondary Verification)</p>

                    <!-- We intentionally keep QR as a link placeholder.
                         If you later add QR image generation, replace this link with an <img>. -->
                    <a class="qr-link" href="<?= e($verifyUrl) ?>">Open Verification Page</a>

                    <div style="margin-top:8px; font-size:12px; color:var(--muted);">
                        Backup token: <span style="font-family: ui-monospace, SFMono-Regular, Menlo, monospace;"><?= e($qrPayload) ?></span>
                    </div>
                </div>
            </div>

        </div>
    </main>
</body>
</html>
