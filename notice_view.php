<?php
require 'db.php';
require 'helpers.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$notice_id = (int)($_GET['id'] ?? 0);
if ($notice_id <= 0) {
    header('Location: resident_dashboard.php');
    exit;
}

$stmt = $pdo->prepare("SELECT n.*, u.full_name AS author_name FROM notices n LEFT JOIN users u ON u.id = n.created_by WHERE n.id = ? LIMIT 1");
$stmt->execute([$notice_id]);
$notice = $stmt->fetch();

if (!$notice) {
    http_response_code(404);
}

$dash = ($_SESSION['role'] ?? '') === 'admin' ? 'admin_dashboard.php' : (($_SESSION['role'] ?? '') === 'security' ? 'security_dashboard.php' : 'resident_dashboard.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <title>Notice - GateKeeper</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<nav id="resident-navbar">
  <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;width:100%;">
    <h3 style="margin:0;color:var(--primary);">📌 Notice</h3>
    <a class="btn" style="background:var(--secondary);" href="<?= e($dash) ?>">Back</a>
  </div>
</nav>

<div class="container" style="margin-top: 20px;">
  <div class="card" style="max-width: 900px; margin: 0 auto;">

    <?php if (!$notice): ?>
      <h3 style="margin:0;">Notice not found</h3>
      <p style="color:#64748b;margin-top:10px;">This notice may have been deleted.</p>
    <?php else: ?>

      <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;">
        <span class="badge"><?= e($notice['category']) ?></span>
        <small style="color:#64748b;">
          <?= date('M d, Y H:i', strtotime((string)$notice['created_at'])) ?>
          <?php if (!empty($notice['author_name'])): ?>
            • Posted by <?= e($notice['author_name']) ?>
          <?php endif; ?>
        </small>
      </div>

      <h2 style="margin: 14px 0 0; font-size: 1.3rem;">
        <?= e($notice['title']) ?>
      </h2>

      <?php if (!empty($notice['image_path'])): ?>
        <a href="<?= e($notice['image_path']) ?>" target="_blank" rel="noreferrer" style="display:block; margin-top: 14px;">
          <img
            src="<?= e($notice['image_path']) ?>"
            alt="Notice Image"
            style="width:100%; max-height: 420px; object-fit: cover; border-radius: 12px; border: 1px solid #e2e8f0;">
        </a>
        <small style="display:block;margin-top:8px;color:#64748b;">Tap image to open full size.</small>
      <?php endif; ?>

      <div style="margin-top: 16px; color: #0f172a; line-height: 1.6;">
        <?= nl2br(e($notice['message'])) ?>
      </div>

    <?php endif; ?>

  </div>
</div>

</body>
</html>
