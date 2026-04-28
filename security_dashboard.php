<?php
// 1. DATABASE CONNECTION
require 'db.php';
require 'helpers.php';

// 2. SECURITY CHECK
// Ensure only logged-in 'security' users can access this page.
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'security') {
    header("Location: index.php");
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    csrf_validate();
}

$message = '';
$error = '';
$verification_result = null;
$resident_verification = null; // Holds resident verification results (ID check)


// --- LOGIC A: VERIFY VISITOR CODE ---
if (isset($_POST['verify_code'])) {
    $code = trim($_POST['access_code']);
    
    // Check if code exists in visitor_passes table
    $stmt = $pdo->prepare("
        SELECT v.*, u.full_name as resident_name, u.house_number 
        FROM visitor_passes v 
        JOIN users u ON v.resident_id = u.id 
        WHERE v.access_code = ?
    ");
    $stmt->execute([$code]);
    $pass = $stmt->fetch();

    if (!$pass) {
        $error = "❌ Invalid Code.";
    } elseif ($pass['status'] === 'used') {
        $error = "⚠️ Code ALREADY used.";
    } elseif (strtotime($pass['valid_until']) < time()) {
        $error = "⏰ Code EXPIRED.";
    } else {
        $verification_result = $pass; // Code is valid, show details
    }
}


// --- LOGIC A2: VERIFY RESIDENT ID (PRIMARY ID) ---
// Security can type the resident identity (e.g., GK-RES-000123)
// This is the PRIMARY verification method. QR is backup.
if (isset($_POST['verify_resident'])) {
    // Guards may either:
    // 1) Type the FULL ID: GK-RES-000123
    // 2) Type only the NUMBER part: 123 (we'll auto-add the prefix + padding)
    //
    // This makes the flow faster at the gate (less typing).
    $raw = trim((string)($_POST['resident_identity'] ?? ($_POST['resident_number'] ?? '')));
    $raw = strtoupper($raw);

    // If the guard entered only digits, convert to GK-RES-000123.
    if ($raw !== '' && preg_match('/^\d{1,6}$/', $raw)) {
        $raw = 'GK-RES-' . str_pad($raw, 6, '0', STR_PAD_LEFT);
    }

    $resident_id_input = $raw;

    if ($resident_id_input === '') {
        $error = "Please enter a Resident ID.";
    } else {
        $stmt = $pdo->prepare("
            SELECT full_name, house_number, profile_photo, resident_status, resident_identity
            FROM users
            WHERE role='resident' AND resident_identity = ?
            LIMIT 1
        ");
        $stmt->execute([$resident_id_input]);
        $resident_verification = $stmt->fetch();

        if (!$resident_verification) {
            $error = "❌ Resident ID not found.";
        } elseif (($resident_verification['resident_status'] ?? 'active') !== 'active') {
            $error = "⚠️ Resident found but status is NOT ACTIVE.";
        } else {
            $message = "✅ Valid resident (ACTIVE).";
        }
    }
}

// --- LOGIC B: CHECK-IN VISITOR ---
if (isset($_POST['confirm_entry'])) {
    $pass_id = $_POST['pass_id'];
    // Update pass status to 'used'
    $stmt = $pdo->prepare("UPDATE visitor_passes SET status = 'used' WHERE id = ?");
    $stmt->execute([$pass_id]);
    $message = "✅ Visitor checked in!";
    $verification_result = null;
}

// --- LOGIC C: LOG A NEW PACKAGE (NEW FEATURE) ---
if (isset($_POST['log_package'])) {
    $res_id = $_POST['resident_id'];
    $courier = trim($_POST['courier_name']);
    
    // Insert new parcel into database with 'pending' status
    $stmt = $pdo->prepare("INSERT INTO parcels (resident_id, courier_name) VALUES (?, ?)");
    $stmt->execute([$res_id, $courier]);
    $message = "📦 Package logged successfully.";
}

// --- LOGIC D: MARK PACKAGE COLLECTED (NEW FEATURE) ---
if (isset($_POST['mark_collected'])) {
    $parcel_id = $_POST['parcel_id'];
    // Update status to collected and set the timestamp
    $stmt = $pdo->prepare("UPDATE parcels SET status = 'collected', collected_at = NOW() WHERE id = ?");
    $stmt->execute([$parcel_id]);
    $message = "✅ Package marked as collected.";
}

// 3. FETCH DATA FOR DISPLAY

// Fetch Recent Visitor Entries
$recent_entries = $pdo->query("SELECT v.*, u.house_number FROM visitor_passes v JOIN users u ON v.resident_id = u.id WHERE v.status = 'used' ORDER BY v.created_at DESC LIMIT 5")->fetchAll();

// Fetch List of Residents (For the 'Select Resident' dropdown)
$residents = $pdo->query("SELECT id, full_name, house_number FROM users WHERE role = 'resident' ORDER BY house_number ASC")->fetchAll();

// Fetch Pending Packages (To display list of uncollected items)
$pending_parcels = $pdo->query("SELECT p.*, u.full_name, u.house_number FROM parcels p JOIN users u ON p.resident_id = u.id WHERE p.status = 'pending' ORDER BY p.arrival_time DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
     <link rel="stylesheet" href="assets/css/theme.css">

    <link rel="manifest" href="manifest.json">
<meta name="theme-color" content="#0f172a">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta charset="UTF-8">
    <title>Security Dashboard - GateKeeper</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Two-column layout for Security Dashboard */
        .security-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .big-input { font-size: 1.5rem; padding: 10px; width: 100%; text-align: center; letter-spacing: 3px; }
        
        /* Specific style for package items */
        .parcel-item {
            background: #fff7ed; border-left: 4px solid #f97316;
            padding: 10px; margin-bottom: 10px;
            display: flex; justify-content: space-between; align-items: center;
        }
    </style>
</head>
<body>

    <nav style="background: #0f172a; color: white; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center;">
        <h3 style="margin:0;">🛡️ GateKeeper Security</h3>
        <div>
            <span>Guard: <?= htmlspecialchars($_SESSION['name']) ?></span>
            <a href="logout.php" class="btn" style="background: #ef4444; margin-left: 15px; padding: 5px 15px;">Logout</a>
        </div>
    </nav>

    <div class="container" style="margin-top: 20px;">
        
        <?php if($message): ?>
            <div style="background: #dcfce7; color: #166534; padding: 10px; margin-bottom: 15px; border-radius: 6px; text-align:center;">
                <?= e($message) ?>
            </div>
        <?php endif; ?>
        <?php if($error): ?>
            <div style="background: #fee2e2; color: #991b1b; padding: 10px; margin-bottom: 15px; border-radius: 6px; text-align:center;">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <div class="security-grid">
            
            <div>
                <div class="card">
                    <h2>🔍 Verify Visitor Pass</h2>
                    <?php if (!$verification_result): ?>
                        <form method="POST">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <input type="text" name="access_code" class="big-input" placeholder="ENTER CODE" required autocomplete="off">
                            <button type="submit" name="verify_code" class="btn" style="width: 100%; margin-top: 10px; background: #2563eb;">Check Code</button>
                        </form>
                    <?php else: ?>
                        <div style="background: #f0fdf4; border: 1px solid #22c55e; padding: 15px; text-align: center;">
                            <h2 style="margin:0; color:#166534;">VALID PASS</h2>
                            <p><strong>Visitor:</strong> <?= htmlspecialchars($verification_result['visitor_name']) ?></p>
                            <p><strong>To:</strong> <?= htmlspecialchars($verification_result['resident_name']) ?> (House <?= $verification_result['house_number'] ?>)</p>
                            <form method="POST">
                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                <input type="hidden" name="pass_id" value="<?= $verification_result['id'] ?>">
                                <button type="submit" name="confirm_entry" class="btn" style="width:100%; background: #166534;">ALLOW ENTRY</button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="card">
                    <h3>Recent Entries</h3>
                    <ul style="padding-left: 20px;">
                        <?php foreach($recent_entries as $entry): ?>
                            <li>
                                <?= htmlspecialchars($entry['visitor_name']) ?> 
                                <span style="color:#666; font-size:0.9em;">(House <?= $entry['house_number'] ?>)</span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <div>
                
                <!-- =======================================================
                     RESIDENT ID VERIFICATION (PRIMARY ID)
                     -------------------------------------------------------
                     Guards can type the Resident ID to confirm identity.
                     This is the main method. QR is only a backup.
                     ======================================================= -->
                <div class="card" style="border-top: 5px solid #22c55e; margin-bottom: 16px;">
                    <h2>🪪 Verify Resident ID</h2>

                    <form method="POST">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

                        <!--
                          Faster gate workflow:
                          - Prefix is fixed and always visible.
                          - Guard types only the last digits.
                          - The backend auto-pads to 6 digits.

                          Example:
                            Input: 123  -> GK-RES-000123
                        -->
                        <div style="display:flex;gap:10px;align-items:center;">
                            <div style="padding:14px 12px;border:1px solid #e2e8f0;border-radius:14px;background:#f1f5f9;font-weight:900;color:#0f172a;white-space:nowrap;">
                                GK-RES-
                            </div>
                            <input type="text"
                                   name="resident_number"
                                   inputmode="numeric"
                                   pattern="[0-9]{1,6}"
                                   class="big-input"
                                   placeholder="000123"
                                   autocomplete="off"
                                   aria-label="Resident ID number"
                                   required>
                        </div>

                        <small style="color:#64748b;display:block;margin-top:8px;">
                            Tip: Type only the last digits (max 6). Example: <strong>123</strong>
                        </small>

                        <button type="submit"
                                name="verify_resident"
                                class="btn"
                                style="width: 100%; margin-top: 10px; background: #22c55e;">
                            Verify Resident
                        </button>
                    </form>

                    <?php if ($resident_verification): ?>
                        <div style="margin-top:14px; padding:12px; border-radius:12px; background:#f0fdf4; border:1px solid #22c55e;">
                            <div style="display:flex; gap:12px; align-items:center;">
                                <?php if (!empty($resident_verification['profile_photo'])): ?>
                                    <img src="<?= e($resident_verification['profile_photo']) ?>" alt="Resident" style="width:56px;height:56px;border-radius:14px;object-fit:cover;">
                                <?php else: ?>
                                    <div style="width:56px;height:56px;border-radius:14px;background:#dcfce7;display:flex;align-items:center;justify-content:center;font-weight:900;color:#166534;">
                                        GK
                                    </div>
                                <?php endif; ?>

                                <div>
                                    <strong style="display:block;"><?= e($resident_verification['full_name']) ?></strong>
                                    <small style="color:#166534;">House: <?= e($resident_verification['house_number'] ?: '—') ?></small><br>
                                    <small style="color:#166534;">Status: <?= e(strtoupper((string)($resident_verification['resident_status'] ?? 'active'))) ?></small>
                                </div>
                            </div>

                            <div style="margin-top:10px;">
                                <a href="verify_resident.php?id=<?= urlencode((string)$resident_verification['resident_identity']) ?>"
                                   target="_blank" rel="noreferrer"
                                   style="display:inline-block; padding:10px 12px; border-radius:12px; background:#16a34a; color:#fff; text-decoration:none; font-weight:800;">
                                    Open Full Verify Page
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

<div class="card" style="border-top: 5px solid #f97316;">
                    <h2>📦 Incoming Package</h2>
                    <form method="POST">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <div class="form-group">
                            <label>Select Resident</label>
                            <select name="resident_id" required style="width:100%; padding:10px;">
                                <option value="">-- Choose House --</option>
                                <?php foreach($residents as $res): ?>
                                    <option value="<?= $res['id'] ?>">
                                        House <?= htmlspecialchars($res['house_number']) ?> - <?= htmlspecialchars($res['full_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Courier / Item Type</label>
                            <input type="text" name="courier_name" placeholder="e.g. Amazon, Food Delivery" required>
                        </div>
                        <button type="submit" name="log_package" class="btn" style="width:100%; background: #f97316;">Log Package</button>
                    </form>
                </div>

                <div class="card">
                    <h3>⚠️ Pending Collection</h3>
                    <?php if(count($pending_parcels) > 0): ?>
                        <?php foreach($pending_parcels as $parcel): ?>
                            <div class="parcel-item">
                                <div>
                                    <strong>House <?= htmlspecialchars($parcel['house_number']) ?></strong>
                                    <br>
                                    <small><?= htmlspecialchars($parcel['courier_name']) ?></small>
                                </div>
                                <form method="POST" style="margin:0;">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="parcel_id" value="<?= $parcel['id'] ?>">
                                    <button type="submit" name="mark_collected" class="btn" style="padding: 5px 10px; font-size: 0.8em; background:#475569;">
                                        Mark Collected
                                    </button>
                                </form>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p style="color:#666;">No packages pending.</p>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</body>
</html>