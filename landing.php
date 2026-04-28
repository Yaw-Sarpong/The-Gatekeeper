<?php
session_start();

// If logged in, route to the right dashboard immediately
if (!empty($_SESSION['user_id']) && !empty($_SESSION['role'])) {
  if ($_SESSION['role'] === 'admin') { header("Location: admin_dashboard.php"); exit; }
  if ($_SESSION['role'] === 'security') { header("Location: security_dashboard.php"); exit; }
  header("Location: resident_dashboard.php"); exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>GateKeeper — Smart Estate Security</title>
  <link rel="stylesheet" href="assets/css/theme.css">
  <link rel="manifest" href="manifest.json">
  <meta name="theme-color" content="#0b1220">
</head>
<body>
  <div class="container" style="min-height:100vh; display:flex; align-items:center;">
    <div class="card" style="width:100%; padding:18px;">
      <div style="display:flex; justify-content:space-between; align-items:center; gap:12px;">
        <div class="logo-pill">GateKeeper</div>
        <span style="font-size:12px; color:var(--muted);">Estate • Government • Smart City</span>
      </div>

      <h1 style="margin:14px 0 8px; font-size:26px; line-height:1.15;">
        Modern, Verified Estate Access Control.
      </h1>

      <p style="margin:0 0 14px; color:var(--muted); font-size:14px; line-height:1.55;">
        Replace pen-and-paper logs, manual resident cards, and sticker passes with secure digital identity,
        time-based visitor passes, and real-time verification — optimized for mobile use.
      </p>

      <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a class="btn btn-primary" href="login.php">Login</a>
        <a class="btn" href="service_directory.php">Browse Services</a>
      </div>

      <div style="margin-top:14px; display:grid; gap:10px;">
        <div class="card" style="padding:12px;">
          <strong>Instant Verification</strong>
          <div style="color:var(--muted); font-size:13px; margin-top:4px;">
            Security confirms resident identity using Resident ID (primary) and QR backup.
          </div>
        </div>
        <div class="card" style="padding:12px;">
          <strong>Audit-Ready Records</strong>
          <div style="color:var(--muted); font-size:13px; margin-top:4px;">
            Visitor entries, passes, and complaint handling are traceable and accountable.
          </div>
        </div>
      </div>

      <div style="margin-top:14px; font-size:12px; color:var(--muted);">
        © <?= date('Y') ?> GateKeeper. All rights reserved.
      </div>
    </div>
  </div>
</body>
</html>
