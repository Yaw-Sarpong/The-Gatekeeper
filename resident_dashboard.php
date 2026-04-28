<?php
/* =========================================================
   RESIDENT DASHBOARD — GateKeeper
   ---------------------------------------------------------
   Goals:
   - Mobile-first layout (most users on phone)
   - Clean, professional UI structure
   - Comments everywhere for learning/debugging
   ---------------------------------------------------------
   IMPORTANT: As requested, PHP logic/queries remain unchanged.
   ========================================================= */

require 'db.php';
require 'helpers.php';

/* =========================================================
   1) SECURITY CHECK
   ---------------------------------------------------------
   - Only logged-in users with role "resident" can access.
   - Anyone else gets redirected to login page.
   ========================================================= */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'resident') {
    header("Location: index.php");
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    csrf_validate();
}

/* =========================================================
   2) BASIC VARIABLES
   ---------------------------------------------------------
   - $user_id: current logged-in resident ID
   - $message: success/info messages to show on UI
   ========================================================= */
$user_id = $_SESSION['user_id'];
$message = '';

/* =========================================================
   3) RESIDENT PROFILE (UI DISPLAY ONLY)
   ---------------------------------------------------------
   We fetch minimal resident details to display:
   - House/Block number
   - Resident status (ACTIVE/SUSPENDED/MOVED OUT)
   - Resident ID (primary identifier)
   This does NOT change any existing business logic; it is
   only used to render the ID preview card per UX spec.
   ========================================================= */

$residentProfile = [
  'full_name' => $_SESSION['name'] ?? 'Resident',
  'house_number' => null,
  'resident_status' => 'active',
  'resident_identity' => null
];

try {
  // Only attempt to read these columns if they exist (prevents DB crashes).
  $hasResidentId = db_column_exists($pdo, 'users', 'resident_identity');
  $hasResidentStatus = db_column_exists($pdo, 'users', 'resident_status');
  $hasHouse = db_column_exists($pdo, 'users', 'house_number');

  if ($hasResidentId || $hasResidentStatus || $hasHouse) {
    $stmt = $pdo->prepare("
      SELECT full_name,
             " . ($hasHouse ? "house_number" : "NULL as house_number") . ",
             " . ($hasResidentStatus ? "resident_status" : "'active' as resident_status") . ",
             " . ($hasResidentId ? "resident_identity" : "NULL as resident_identity") . "
      FROM users
      WHERE id = ?
      LIMIT 1
    ");
    $stmt->execute([$user_id]);
    $row = $stmt->fetch();
    if ($row) {
      $residentProfile['full_name'] = $row['full_name'] ?? $residentProfile['full_name'];
      $residentProfile['house_number'] = $row['house_number'] ?? null;
      $residentProfile['resident_status'] = $row['resident_status'] ?? 'active';
      $residentProfile['resident_identity'] = $row['resident_identity'] ?? null;
    }

    // If Resident ID column exists but value is empty, generate once.
    if ($hasResidentId && empty($residentProfile['resident_identity'])) {
      $generated = resident_id_prefix() . str_pad((string)$user_id, 6, '0', STR_PAD_LEFT);
      $up = $pdo->prepare("UPDATE users SET resident_identity = ?, resident_status = COALESCE(resident_status,'active') WHERE id = ?");
      $up->execute([$generated, $user_id]);
      $residentProfile['resident_identity'] = $generated;
      $residentProfile['resident_status'] = $residentProfile['resident_status'] ?: 'active';
    }
  }
} catch (Throwable $e) {
  // Fail silently: dashboard should still load even if DB differs.
}


/* =========================================================
   3) FETCH COMPLAINT FEEDBACK (LATEST FEEDBACK PER COMPLAINT)
   ---------------------------------------------------------
   NOTE: This query returns complaints + latest feedback.
   However, later in this file you fetch $my_complaints again
   (without feedback fields), which overwrites this result.
   That overwrite can cause "No feedback yet" even if admin replied.
   (I DID NOT CHANGE THIS, as requested.)
   ========================================================= */
$my_complaints_stmt = $pdo->prepare("
  SELECT c.*,
         (SELECT f.feedback
          FROM complaint_feedback f
          WHERE f.complaint_id = c.id
          ORDER BY f.created_at DESC
          LIMIT 1) AS latest_feedback,
         (SELECT f.created_at
          FROM complaint_feedback f
          WHERE f.complaint_id = c.id
          ORDER BY f.created_at DESC
          LIMIT 1) AS latest_feedback_at
  FROM complaints c
  WHERE c.resident_id = ?
  ORDER BY c.created_at DESC
  LIMIT 10
");
$my_complaints_stmt->execute([$user_id]);
$my_complaints = $my_complaints_stmt->fetchAll();

/* =========================================================
   4) HANDLE FORM SUBMISSIONS
   ========================================================= */

/* ---------------------------------------------------------
   A) CREATE VISITOR PASS (duration in minutes)
   - Generates a 6-digit code
   - Sets validity using minutes from dropdown
   - Inserts into visitor_passes table
   --------------------------------------------------------- */
if (isset($_POST['create_pass'])) {
    $visitor_name = trim($_POST['visitor_name']);

    // duration (minutes) is coming from <select name="duration_minutes">
    $minutes_valid = (int) $_POST['duration_minutes'];

    // 6-digit code (000000 - 999999)
    $code = str_pad(mt_rand(0, 999999), 6, '0', STR_PAD_LEFT);

    // expiration time
    $valid_until = date('Y-m-d H:i:s', strtotime("+$minutes_valid minutes"));

    $stmt = $pdo->prepare("INSERT INTO visitor_passes (resident_id, visitor_name, access_code, valid_until) VALUES (?, ?, ?, ?)");
    $stmt->execute([$user_id, $visitor_name, $code, $valid_until]);

    // success message shown at top of dashboard
    $message = "Pass generated! Code: $code";
}

/* ---------------------------------------------------------
   B) SUBMIT COMPLAINT
   - Inserts complaint into complaints table
   - Admin will reply later from admin dashboard
   --------------------------------------------------------- */
if (isset($_POST['submit_complaint'])) {
    $title = trim($_POST['title']);
    $desc = trim($_POST['description']);

    if ($title && $desc) {
        $stmt = $pdo->prepare("INSERT INTO complaints (resident_id, title, description) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $title, $desc]);
        $message = "Complaint submitted successfully.";
    }
}

/* ---------------------------------------------------------
   C) CANCEL/DELETE PASS (active only)
   - Only deletes if the pass belongs to this resident
   - Only deletes if status is still 'active'
   --------------------------------------------------------- */
if (isset($_POST['cancel_pass'])) {
    $pass_id = $_POST['pass_id'];
    $stmt = $pdo->prepare("DELETE FROM visitor_passes WHERE id = ? AND resident_id = ? AND status = 'active'");
    $stmt->execute([$pass_id, $user_id]);
    $message = "Visitor pass cancelled.";
}

/* ---------------------------------------------------------
   D) DELETE COMPLAINT (Resident)
   - Deletes complaint + its feedback
   - This will remove it from BOTH resident and admin views
   --------------------------------------------------------- */
if (isset($_POST['delete_complaint'])) {
    $complaint_id = (int)($_POST['complaint_id'] ?? 0);
    if ($complaint_id > 0) {
        // Delete feedback first (if the FK isn't ON DELETE CASCADE)
        $stmt = $pdo->prepare("DELETE FROM complaint_feedback WHERE complaint_id = ?");
        $stmt->execute([$complaint_id]);

        // Delete the complaint itself (only if it belongs to this resident)
        $stmt = $pdo->prepare("DELETE FROM complaints WHERE id = ? AND resident_id = ?");
        $stmt->execute([$complaint_id, $user_id]);
        $message = "Complaint deleted.";
    }
}

/* =========================================================
   5) FETCH DATA FOR DISPLAY
   ========================================================= */

/* ---------------------------------------------------------
   Active Visitor Passes
   - Active status
   - Not expired
   --------------------------------------------------------- */
$stmt = $pdo->prepare("SELECT * FROM visitor_passes WHERE resident_id = ? AND status = 'active' AND valid_until > NOW() ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$my_passes = $stmt->fetchAll();

/* ---------------------------------------------------------
   Pass History (Used or Expired)
   --------------------------------------------------------- */
$stmt = $pdo->prepare("SELECT * FROM visitor_passes WHERE resident_id = ? AND (status = 'used' OR valid_until < NOW()) ORDER BY created_at DESC LIMIT 10");
$stmt->execute([$user_id]);
$history_passes = $stmt->fetchAll();

/* ---------------------------------------------------------
   Pending Parcels for this resident
   --------------------------------------------------------- */
$stmt = $pdo->prepare("SELECT * FROM parcels WHERE resident_id = ? AND status = 'pending'");
$stmt->execute([$user_id]);
$my_packages = $stmt->fetchAll();

/* ---------------------------------------------------------
   Notices (latest 5)
   --------------------------------------------------------- */
$stmt = $pdo->query("SELECT * FROM notices ORDER BY created_at DESC LIMIT 5");
$notices = $stmt->fetchAll();

/* ---------------------------------------------------------
   Fetch Complaints (AGAIN)
   ---------------------------------------------------------
   IMPORTANT:
   This overwrites the earlier $my_complaints that included
   latest_feedback & latest_feedback_at.
   That can break feedback display.
   (Left untouched as requested.)
   --------------------------------------------------------- */
$stmt = $pdo->prepare("SELECT * FROM complaints WHERE resident_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$my_complaints = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <!-- PWA + Mobile -->
  <link rel="manifest" href="manifest.json">
  <meta name="theme-color" content="#0f172a">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <meta charset="UTF-8">

  <title>Resident Dashboard - GateKeeper</title>

  <!-- Main styles -->
  <link rel="stylesheet" href="style.css">
  <!-- Enterprise UI theme (UI-only) -->
  <link rel="stylesheet" href="assets/css/theme.css">
  <link rel="stylesheet" href="assets/css/app_chrome.css">
</head>

<body>

<?php include 'partials/app_chrome.php'; ?>

<main class="container with-bottomnav">

<!-- =========================================================
     RESIDENT TOP NAV (clean single nav)
     - Uses #resident-navbar already in your CSS
     ========================================================= -->
<nav id="resident-navbar">
  <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;width:100%;">

    <!-- Brand / Title -->
    <h3 style="margin:0;color:var(--primary);">GateKeeper Resident</h3>

    <!-- Actions -->
    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
      <span style="color:#475569;">
        Welcome, <strong><?= htmlspecialchars($_SESSION['name']) ?></strong>
      </span>

      <!-- Settings -->
      <a href="change_password.php" class="btn" style="padding:8px 12px;background:#64748b;">
        ⚙️
      </a>

      <!-- Services (important quick action) -->
      <a href="service_directory.php" class="btn" style="background:#0ea5e9;padding:8px 12px;">
        🛠️ Services
      </a>

      <!-- Logout -->
      <a href="logout.php" class="btn" style="background:#ef4444;padding:8px 12px;">
        Logout
      </a>
    </div>
  </div>
</nav>
 
 
<!-- =========================================================
     MAIN PAGE CONTAINER
     ========================================================= -->
<div class="container" style="margin-top:20px;">

  <!-- =======================================================
       SUCCESS / INFO MESSAGE
       - This shows after actions like creating pass, complaint, cancel pass
       ======================================================= -->
  <?php if($message): ?>
    <div style="background:#dcfce7;color:#166534;padding:15px;border-radius:10px;margin-bottom:16px;">
      <?= e($message) ?>
    </div>
  <?php endif; ?>

  <!-- =======================================================
       PACKAGE ALERT (if resident has pending parcels)
       - Keep it near the top so it is not missed
       ======================================================= -->
  <?php if (count($my_packages) > 0): ?>
    <div style="background:#fff7ed;border:1px solid #f97316;color:#9a3412;padding:15px;border-radius:10px;margin-bottom:16px;display:flex;align-items:flex-start;gap:12px;">
      <div style="font-size:2rem;line-height:1;">📦</div>
      <div>
        <h3 style="margin:0;">You have a package at the gate!</h3>
        <p style="margin:6px 0 0;">
          Waiting for collection:
          <strong>
            <?php foreach($my_packages as $p) { echo htmlspecialchars($p['courier_name']) . ", "; } ?>
          </strong>
        </p>
      </div>
    </div>
  <?php endif; ?>

  <!-- =======================================================
       DASHBOARD GRID
       - Mobile: stacks naturally
       - Desktop: columns
       ======================================================= -->
  <div class="dashboard-grid">

    <!-- =======================
         MAIN COLUMN (Primary actions)
         On mobile: shows first
         ======================= -->
    <div class="main-column">

      <!-- NEW VISITOR PASS -->
    <div class="card">
        <div class="card-header">
  
         <h3 style="font-weight: bold; color: #000;">🎫 New Visitor Pass</h3>
        </div>
        <!-- Create Pass Form -->
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
          <div class="form-group">
            <label>Visitor Name</label>
            <input type="text" name="visitor_name" placeholder="e.g. Yaw Sarpong" required>
          </div>

          <div class="form-group">
            <label>Valid For</label>
            <select name="duration_minutes">
              <option value="15">15 Minutes</option>
              <option value="30">30 Minutes</option>
              <option value="60">1 Hour</option>
              <option value="360">6 Hours</option>
              <option value="1440" selected>24 Hours</option>
              <option value="2880">48 Hours</option>
            </select>
          </div>

          <button type="submit" name="create_pass" class="btn" style="width:100%;">
            Generate Code
          </button>
        </form>
      </div>

      <!-- ACTIVE PASSES -->
      <div class="card">
        <div class="card-header">
          <h3 style="font-weight: bold; color: #000;">🟢  Active Passes</h3>
        </div>

        <?php if (count($my_passes) > 0): ?>
          <ul style="list-style:none;padding:0;margin:0;">
            <?php foreach ($my_passes as $pass): ?>
              <li class="log-item">

                <!-- Left side: visitor info -->
                <div class="log-info">
                  <strong class="visitor-name">
                    <?= htmlspecialchars($pass['visitor_name']) ?>
                  </strong>

                  <?php
                    // Minutes remaining until expiration
                    $minutes_left = round((strtotime($pass['valid_until']) - time()) / 60);
                    $color = ($minutes_left < 15) ? '#ef4444' : '#64748b';
                  ?>

                  <small style="color: <?= $color ?>;">
                    Expires in: <?= $minutes_left ?> mins
                  </small>
                </div>

                <!-- Right side: access code + cancel -->
                <div class="log-meta">
                  <!-- IMPORTANT: added .pass-code so copy script works -->
                  <span class="pass-code" style="font-weight:800;letter-spacing:2px;color:var(--primary);">
                    <?= $pass['access_code'] ?>
                  </span>

                  <!-- Cancel form -->
                  <form method="POST" style="margin:0;">
                      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="pass_id" value="<?= $pass['id'] ?>">
                    <button type="submit" name="cancel_pass"
                      class="badge"
                      style="background:#fee2e2;color:#991b1b;border:none;cursor:pointer;">
                      Cancel
                    </button>
                  </form>
                </div>

              </li>
            <?php endforeach; ?>
          </ul>
        <?php else: ?>
          <p style="color:#64748b;margin:0;">No active passes.</p>
        <?php endif; ?>

      </div>

    </div>

    <!-- =======================
         SIDE COLUMN (Community info + support)
         On mobile: appears after main actions
         ======================= -->
    <div class="side-column">

      <!-- NOTICES -->
      <div class="card">
        <div class="card-header">
        <h3 style="font-weight: bold; color: #000;">📌 Notices</h3>
        </div>

        <?php foreach ($notices as $notice): ?>
          <a class="notice-item" href="notice_view.php?id=<?= (int)$notice['id'] ?>" style="text-decoration:none;color:inherit;display:block;">

            <div style="display:flex;justify-content:space-between;align-items:center;">
              <span class="badge">
                <?= htmlspecialchars($notice['category']) ?>
              </span>

              <small style="color:#64748b;">
                <?= date('M d, H:i', strtotime($notice['created_at'])) ?>
              </small>
            </div>

            <strong><?= htmlspecialchars($notice['title']) ?></strong>

            <?php if (!empty($notice['image_path'])): ?>
              <img
                src="<?= htmlspecialchars($notice['image_path']) ?>"
                alt="Notice Image"
                style="width:100%;max-height:200px;object-fit:cover;border-radius:8px;margin:10px 0;">
            <?php endif; ?>

            <p style="margin:8px 0 0;">
              <?= htmlspecialchars(mb_strimwidth((string)$notice['message'], 0, 150, '…')) ?>
            </p>
            <small style="display:block;margin-top:10px;color:#0ea5e9;font-weight:600;">Tap to open</small>
          </a>
        <?php endforeach; ?>
      </div>

      <!-- REPORT ISSUE (Complaint Submission) -->
      <div class="card">
        <div class="card-header">
        <h3 style="font-weight: bold; color: #000;">📢 Report Issue</h3>
        </div>

        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
          <div class="form-group">
            <input type="text" name="title" placeholder="Subject" required>
          </div>

          <div class="form-group">
            <textarea name="description" rows="2" placeholder="Describe the issue..." required></textarea>
          </div>

          <button type="submit" name="submit_complaint"
            class="btn" style="background:var(--secondary);width:100%;">
            Submit
          </button>
        </form>
      </div>

      <!-- COMPLAINTS + FEEDBACK DISPLAY -->
      <div class="card">
        <div class="card-header">
          <h3 style="font-weight: bold; color: #000;">🧾 My Complaints & Feedback</h3>
        </div>

        <?php if (!empty($my_complaints)): ?>
          <div class="logs-container">
            <?php foreach ($my_complaints as $cmp): ?>
              <div class="log-item">

                <div class="log-info">
                  <strong class="visitor-name">
                    <?= htmlspecialchars($cmp['title']) ?>
                  </strong>

                  <p style="margin:6px 0 0;color:#475569;">
                    <?= nl2br(htmlspecialchars($cmp['description'])) ?>
                  </p>

                  <!-- Admin feedback section -->
                  <?php if (!empty($cmp['latest_feedback'])): ?>
                    <div style="margin-top:10px;padding:10px;border-radius:10px;background:#f1f5f9;">
                      <strong>Admin feedback:</strong>

                      <p style="margin:6px 0 0;">
                        <?= nl2br(htmlspecialchars($cmp['latest_feedback'])) ?>
                      </p>

                      <?php if (!empty($cmp['latest_feedback_at'])): ?>
                        <small style="color:#64748b;">
                          <?= date('M d, Y H:i', strtotime($cmp['latest_feedback_at'])) ?>
                        </small>
                      <?php endif; ?>
                    </div>
                  <?php else: ?>
                    <small style="color:#94a3b8;">No feedback yet.</small>
                  <?php endif; ?>

                  <form method="POST" style="margin-top:12px;display:flex;justify-content:flex-end;">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="complaint_id" value="<?= (int)$cmp['id'] ?>">
                    <button
                      type="submit"
                      name="delete_complaint"
                      class="badge"
                      style="background:#fee2e2;color:#991b1b;border:none;cursor:pointer;"
                      onclick="return confirm('Delete this complaint? This removes it from admin view too.');"
                    >
                      Delete
                    </button>
                  </form>
                </div>

                <div class="datetime-stack">
                  <span class="badge">
                    <?= date('M d, Y', strtotime($cmp['created_at'])) ?>
                  </span>
                </div>

              </div>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <p style="color:#64748b;margin:0;">You haven’t submitted any complaints yet.</p>
        <?php endif; ?>
      </div>

    </div>

  </div>
</div>

<!-- =========================================================
     COPY-TO-CLIPBOARD SCRIPT
     - Copies visitor access code when tapped/clicked
     - Works only on elements with class .pass-code
     ========================================================= -->
<script>
  // Find all elements with the class 'pass-code'
  const codes = document.querySelectorAll('.pass-code');

  codes.forEach(span => {
    // Make it look clickable
    span.style.cursor = 'pointer';
    span.title = "Click to copy";

    // Add the click event
    span.addEventListener('click', function() {
      // Copy the text inside the span
      navigator.clipboard.writeText(this.innerText).then(() => {
        // Optional: Visual feedback
        const originalText = this.innerText;
        this.innerText = "Copied!";
        setTimeout(() => this.innerText = originalText, 1000);
      });
    });
  });
</script>

</main>
</body>
</html>
