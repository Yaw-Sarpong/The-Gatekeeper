<?php
session_start();

// After a short loading screen, route based on role
$next = "login.php";
if (!empty($_SESSION['user_id']) && !empty($_SESSION['role'])) {
  if ($_SESSION['role'] === 'admin') $next = "admin_dashboard.php";
  elseif ($_SESSION['role'] === 'security') $next = "security_dashboard.php";
  else $next = "resident_dashboard.php";
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>GateKeeper</title>
  <link rel="stylesheet" href="assets/css/theme.css">
  <meta http-equiv="refresh" content="0.9;url=<?= $next ?>">
</head>
<body>
  <div class="container" style="min-height:100vh; display:flex; align-items:center; justify-content:center;">
    <div class="card" style="width:min(420px, 100%); text-align:center; padding:22px;">
      <div class="logo-pill" style="display:inline-block;">GateKeeper</div>
      <div style="margin-top:12px; font-weight:750;">Loading…</div>
      <div style="margin-top:6px; color:var(--muted); font-size:13px;">
        Securing access • Preparing dashboard
      </div>

      <div style="height:10px; margin-top:16px; border-radius:999px; background:rgba(255,255,255,0.08); overflow:hidden;">
        <div style="height:100%; width:45%; background:var(--accent); border-radius:999px; animation: move 0.9s linear infinite;"></div>
      </div>
    </div>
  </div>

  <style>
    @keyframes move { 0%{transform:translateX(-30%)} 100%{transform:translateX(160%)} }
  </style>
</body>
</html>
