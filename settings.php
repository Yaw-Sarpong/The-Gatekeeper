<?php
/* =========================================================
   SETTINGS (Resident)
   ---------------------------------------------------------
   UI-only page that groups account actions:
   - View/change password
   - Logout
   - (Optional) quick links
   NOTE: No business logic is changed; this page only links
         to existing flows already in the project.
   ========================================================= */
require 'db.php';
require 'helpers.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: index.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <meta name="theme-color" content="#0b1220">
  <link rel="manifest" href="manifest.json">
  <title>Settings - GateKeeper</title>

  <!-- Existing base styles -->
  <link rel="stylesheet" href="style.css">
  <!-- New enterprise UI theme -->
  <link rel="stylesheet" href="assets/css/theme.css">
  <link rel="stylesheet" href="assets/css/app_chrome.css">
</head>
<body>
  <?php include 'partials/app_chrome.php'; ?>

  <main class="container with-bottombar">
    <section class="gk-card">
      <h1 class="gk-h2" style="font-size:18px;">Settings</h1>
      <p class="gk-muted" style="margin-top:-2px;">Account and security preferences.</p>

      <div style="display:grid;gap:10px;margin-top:14px;">
        <a class="gk-btn" href="change_password.php">Password &amp; Security</a>
        <?php if (($_SESSION['role'] ?? '') === 'resident'): ?>
          <!-- Resident Identity: primary ID for gate verification -->
          <a class="gk-btn" href="resident_id.php">My Resident Digital ID</a>
        <?php endif; ?>
        <a class="gk-btn" href="resident_dashboard.php">Back to Home</a>

        <!-- Destructive action (logout) is clearly separated -->
        <a class="gk-btn" href="logout.php" style="border-color: rgba(220,38,38,0.35); color:#fecaca;">
          Logout
        </a>
      </div>
    </section>
  </main>
</body>
</html>
