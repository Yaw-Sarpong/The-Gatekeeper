<?php
/* =========================================================
   RESIDENT VERIFICATION — GateKeeper
   ---------------------------------------------------------
   Purpose:
   - Security personnel verify resident authenticity instantly.
   - Verifies the PRIMARY Resident ID (GK-RES-000123).
   - QR token can be used as a secondary backup.
   ---------------------------------------------------------
   UX priorities:
   - High contrast
   - Large readable result
   - Simple back button
   ---------------------------------------------------------
   IMPORTANT:
   - Does not alter existing business logic.
   - Handles missing DB columns gracefully.
   ========================================================= */

require 'db.php';
require 'helpers.php';

// Security / Admin only (prevents public exposure of resident info)
$role = $_SESSION['role'] ?? '';
if (empty($_SESSION['user_id']) || !in_array($role, ['security', 'admin'], true)) {
    header("Location: index.php?login=1");
    exit;
}

// ---------- SCHEMA SAFETY ----------
$required = ['resident_identity', 'resident_status'];
$missing = [];
foreach ($required as $col) {
    if (!db_column_exists($pdo, 'users', $col)) $missing[] = $col;
}
if (!empty($missing)) {
    $missingList = implode(', ', array_map('e', $missing));
    ?>
    <!doctype html>
    <html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Verify Resident</title>
        <link rel="stylesheet" href="assets/css/theme.css">
        <link rel="stylesheet" href="assets/css/app_chrome.css">
    </head>
    <body>
        <?php include 'partials/app_chrome.php'; ?>
        <main class="container with-bottombar">
            <div class="card">
                <h2 style="margin:0 0 8px;">Resident Verification</h2>
                <p style="margin:0; color:var(--muted); line-height:1.6;">
                    Database missing required columns: <strong><?= $missingList ?></strong>.
                    Run <strong>/migrations/002_resident_identity.sql</strong> in phpMyAdmin.
                </p>
            </div>
        </main>
    </body>
    </html>
    <?php
    exit;
}

// ---------- INPUT (Resident ID primary, Token backup) ----------
/**
 * Acceptable inputs:
 * - ?id=GK-RES-000123  (primary)
 * - ?num=123           (security types numeric only)
 * - ?token=...         (backup token)
 */
$rid = trim((string)($_GET['id'] ?? ''));
$num = trim((string)($_GET['num'] ?? ''));
$token = trim((string)($_GET['token'] ?? ''));

// If numeric provided, build full resident ID with prefix
if ($rid === '' && $num !== '') {
    $rid = resident_id_prefix() . str_pad(preg_replace('/\D+/', '', $num), 6, '0', STR_PAD_LEFT);
}

$resident = null;
$resultState = null; // 'valid' | 'invalid' | 'expired'

// ---------- FETCH RESIDENT ----------
if ($rid !== '') {
    $stmt = $pdo->prepare("
        SELECT id, full_name, house_number, profile_photo, resident_identity, resident_status
        FROM users
        WHERE resident_identity = ?
        LIMIT 1
    ");
    $stmt->execute([$rid]);
    $resident = $stmt->fetch();
} elseif ($token !== '' && db_column_exists($pdo, 'users', 'resident_qr_token')) {
    $stmt = $pdo->prepare("
        SELECT id, full_name, house_number, profile_photo, resident_identity, resident_status
        FROM users
        WHERE resident_qr_token = ?
        LIMIT 1
    ");
    $stmt->execute([$token]);
    $resident = $stmt->fetch();
}

// Determine result state
if (!$resident) {
    $resultState = 'invalid';
} else {
    $status = strtolower((string)($resident['resident_status'] ?? 'active'));
    $resultState = ($status === 'active') ? 'valid' : 'expired';
}

// Photo (optional)
$photo = $resident['profile_photo'] ?? '';
$photoPath = (!empty($photo)) ? "uploads/" . basename($photo) : '';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Resident Verification</title>
    <link rel="stylesheet" href="assets/css/theme.css">
    <link rel="stylesheet" href="assets/css/app_chrome.css">

    <style>
        /* =========================================================
           SECURITY VERIFICATION — UI (FAST + CLEAR)
           ========================================================= */
        .wrap{ display:flex; flex-direction:column; gap:14px; }
        .page-title{ margin:0; font-size:18px; font-weight:900; }
        .sub{ margin:0; color:var(--muted); font-size:13px; line-height:1.5; }

        .verify-form{ display:flex; gap:10px; align-items:center; }
        .prefix{
            padding: 12px 12px;
            border-radius: 14px;
            border: 1px solid var(--border);
            background: rgba(255,255,255,0.06);
            font-weight: 900;
            letter-spacing: .6px;
            white-space: nowrap;
        }
        .num-input{
            flex:1;
            height: 46px;
            border-radius: 14px;
            border: 1px solid var(--border);
            background: rgba(255,255,255,0.06);
            color: var(--text);
            padding: 0 14px;
            font-size: 16px;
            font-weight: 800;
            outline:none;
        }
        .btn-go{
            height: 46px;
            padding: 0 14px;
            border-radius: 14px;
            border: 0;
            background: var(--accent);
            color: white;
            font-weight: 900;
            cursor: pointer;
        }

        .result{
            padding: 16px;
            border-radius: 18px;
            border: 1px solid var(--border);
            background: rgba(255,255,255,0.06);
        }
        .result.valid{ border-color: rgba(22,163,74,0.40); background: rgba(22,163,74,0.12); }
        .result.invalid{ border-color: rgba(220,38,38,0.40); background: rgba(220,38,38,0.12); }
        .result.expired{ border-color: rgba(220,38,38,0.40); background: rgba(220,38,38,0.12); }

        .result-top{ display:flex; gap:12px; align-items:center; }
        .avatar{
            width: 62px; height: 62px;
            border-radius: 16px;
            border: 1px solid var(--border);
            background: rgba(255,255,255,0.06);
            overflow:hidden;
            flex: 0 0 auto;
            display:flex; align-items:center; justify-content:center;
            color: var(--muted);
            font-weight: 900;
            font-size: 18px;
        }
        .avatar img{ width:100%; height:100%; object-fit:cover; display:block; }

        .r-meta{ line-height:1.3; }
        .r-meta h2{ margin:0; font-size: 18px; font-weight: 950; }
        .r-meta p{ margin:4px 0 0; color: var(--muted); font-weight: 700; }

        .stamp{
            margin-top: 14px;
            font-size: 18px;
            font-weight: 1000;
            letter-spacing: 1px;
            text-align:center;
            padding: 10px;
            border-radius: 14px;
            border: 1px solid var(--border);
        }
        .stamp.valid{ background: rgba(22,163,74,0.20); border-color: rgba(22,163,74,0.45); }
        .stamp.invalid{ background: rgba(220,38,38,0.20); border-color: rgba(220,38,38,0.45); }
        .stamp.expired{ background: rgba(220,38,38,0.20); border-color: rgba(220,38,38,0.45); }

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
        <div class="wrap">

            <a class="back-btn" href="security_dashboard.php">← Back</a>

            <div class="card">
                <h1 class="page-title">Resident Verification</h1>
                <p class="sub">Enter the resident number to verify. The prefix is fixed.</p>

                <!-- Security types numeric part only -->
                <form class="verify-form" method="get" action="verify_resident.php">
                    <div class="prefix"><?= e(resident_id_prefix()) ?></div>
                    <input class="num-input" type="number" name="num" inputmode="numeric" placeholder="000123" required>
                    <button class="btn-go" type="submit">Verify</button>
                </form>
            </div>

            <div class="result <?= e($resultState) ?>">
                <?php if ($resultState === 'invalid'): ?>
                    <div class="stamp invalid">INVALID</div>
                    <p style="margin:12px 0 0; text-align:center; color:var(--muted); font-weight:700;">
                        No resident record found for the provided ID.
                    </p>
                <?php else: ?>
                    <div class="result-top">
                        <div class="avatar">
                            <?php if (!empty($photoPath) && file_exists($photoPath)): ?>
                                <img src="<?= e($photoPath) ?>" alt="Resident Photo">
                            <?php else: ?>
                                <?= e(strtoupper(substr((string)$resident['full_name'], 0, 1))) ?>
                            <?php endif; ?>
                        </div>
                        <div class="r-meta">
                            <h2><?= e($resident['full_name']) ?></h2>
                            <p>House: <?= e($resident['house_number'] ?? '—') ?></p>
                            <p>ID: <?= e($resident['resident_identity']) ?></p>
                        </div>
                    </div>

                    <?php if ($resultState === 'valid'): ?>
                        <div class="stamp valid">VALID</div>
                    <?php else: ?>
                        <div class="stamp expired">EXPIRED</div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

        </div>
    </main>
</body>
</html>
