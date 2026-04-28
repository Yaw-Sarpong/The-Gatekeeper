<?php
/**
 * ADMIN: ALL GATE LOGS
 * ------------------------------------------------------------
 * Dashboard shows only RECENT logs.
 * This page reveals the FULL history (most recent first).
 */

require 'db.php';
require 'helpers.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: index.php");
    exit;
}

// ------------------------------------------------------------
// FILTERS (mobile-friendly, production style)
// ------------------------------------------------------------
// We keep filters in GET so the URL can be shared / bookmarked.

$filter_status = (string)($_GET['status'] ?? 'all');
$q_visitor     = trim((string)($_GET['visitor'] ?? ''));
$q_resident    = trim((string)($_GET['resident'] ?? ''));
$q_house       = trim((string)($_GET['house'] ?? ''));
$q_code        = trim((string)($_GET['code'] ?? ''));
$date_from     = trim((string)($_GET['date_from'] ?? ''));
$date_to       = trim((string)($_GET['date_to'] ?? ''));
$time_from     = trim((string)($_GET['time_from'] ?? ''));
$time_to       = trim((string)($_GET['time_to'] ?? ''));

$whereParts = [];
$params = [];

if (in_array($filter_status, ['active','used','expired'], true)) {
    $whereParts[] = "v.status = ?";
    $params[] = $filter_status;
}

if ($q_visitor !== '') {
    $whereParts[] = "v.visitor_name LIKE ?";
    $params[] = "%{$q_visitor}%";
}

if ($q_resident !== '') {
    $whereParts[] = "u.full_name LIKE ?";
    $params[] = "%{$q_resident}%";
}

if ($q_house !== '') {
    $whereParts[] = "u.house_number LIKE ?";
    $params[] = "%{$q_house}%";
}

if ($q_code !== '') {
    $whereParts[] = "v.access_code LIKE ?";
    $params[] = "%{$q_code}%";
}

// Date filters: compare only the DATE part of created_at.
if ($date_from !== '') {
    $whereParts[] = "DATE(v.created_at) >= ?";
    $params[] = $date_from;
}
if ($date_to !== '') {
    $whereParts[] = "DATE(v.created_at) <= ?";
    $params[] = $date_to;
}

// Time filters: compare only the TIME part of created_at.
if ($time_from !== '') {
    $whereParts[] = "TIME(v.created_at) >= ?";
    $params[] = $time_from;
}
if ($time_to !== '') {
    $whereParts[] = "TIME(v.created_at) <= ?";
    $params[] = $time_to;
}

$where = $whereParts ? ('WHERE ' . implode(' AND ', $whereParts)) : '';

// Fetch logs (most recent first)
$stmt = $pdo->prepare("
    SELECT v.*, u.house_number, u.full_name AS resident_name
    FROM visitor_passes v
    JOIN users u ON v.resident_id = u.id
    $where
    ORDER BY v.created_at DESC
");
$stmt->execute($params);
$logs = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>All Gate Logs - Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container" style="max-width:1000px;">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;">
        <h2 style="margin:0;">📖 All Gate Logs</h2>
        <a class="btn" href="admin_dashboard.php" style="padding:10px 12px;background:#64748b;">← Back</a>
    </div>

    <div class="card" style="margin-top:14px;">
        <!--
          Mobile-first filter form:
          - Uses simple native inputs (fast + accessible).
          - Stacks naturally on small screens.
        -->
        <form method="GET" style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px;align-items:end;">
            <div>
                <label style="color:#475569;font-weight:700;display:block;margin-bottom:6px;">Status</label>
                <select name="status" style="width:100%;padding:10px;border-radius:10px;border:1px solid #e2e8f0;">
                    <option value="all" <?= $filter_status==='all'?'selected':'' ?>>All</option>
                    <option value="active" <?= $filter_status==='active'?'selected':'' ?>>Active</option>
                    <option value="used" <?= $filter_status==='used'?'selected':'' ?>>Used</option>
                    <option value="expired" <?= $filter_status==='expired'?'selected':'' ?>>Expired</option>
                </select>
            </div>

            <div>
                <label style="color:#475569;font-weight:700;display:block;margin-bottom:6px;">Visitor name</label>
                <input type="text" name="visitor" value="<?= e($q_visitor) ?>" placeholder="e.g. John" style="width:100%;padding:10px;border-radius:10px;border:1px solid #e2e8f0;">
            </div>

            <div>
                <label style="color:#475569;font-weight:700;display:block;margin-bottom:6px;">Resident name</label>
                <input type="text" name="resident" value="<?= e($q_resident) ?>" placeholder="e.g. Nana" style="width:100%;padding:10px;border-radius:10px;border:1px solid #e2e8f0;">
            </div>

            <div>
                <label style="color:#475569;font-weight:700;display:block;margin-bottom:6px;">House number</label>
                <input type="text" name="house" value="<?= e($q_house) ?>" placeholder="e.g. B12" style="width:100%;padding:10px;border-radius:10px;border:1px solid #e2e8f0;">
            </div>

            <div>
                <label style="color:#475569;font-weight:700;display:block;margin-bottom:6px;">Access code</label>
                <input type="text" name="code" value="<?= e($q_code) ?>" placeholder="e.g. 123456" style="width:100%;padding:10px;border-radius:10px;border:1px solid #e2e8f0;">
            </div>

            <div>
                <label style="color:#475569;font-weight:700;display:block;margin-bottom:6px;">Date from</label>
                <input type="date" name="date_from" value="<?= e($date_from) ?>" style="width:100%;padding:10px;border-radius:10px;border:1px solid #e2e8f0;">
            </div>

            <div>
                <label style="color:#475569;font-weight:700;display:block;margin-bottom:6px;">Date to</label>
                <input type="date" name="date_to" value="<?= e($date_to) ?>" style="width:100%;padding:10px;border-radius:10px;border:1px solid #e2e8f0;">
            </div>

            <div>
                <label style="color:#475569;font-weight:700;display:block;margin-bottom:6px;">Time from</label>
                <input type="time" name="time_from" value="<?= e($time_from) ?>" style="width:100%;padding:10px;border-radius:10px;border:1px solid #e2e8f0;">
            </div>

            <div>
                <label style="color:#475569;font-weight:700;display:block;margin-bottom:6px;">Time to</label>
                <input type="time" name="time_to" value="<?= e($time_to) ?>" style="width:100%;padding:10px;border-radius:10px;border:1px solid #e2e8f0;">
            </div>

            <div style="grid-column:1/-1;display:flex;gap:10px;flex-wrap:wrap;">
                <button class="btn" type="submit" style="padding:10px 12px;">Apply filters</button>
                <a class="btn" href="admin_logs.php" style="padding:10px 12px;background:#f1f5f9;color:#0f172a;border:1px solid #e2e8f0;">Reset</a>
            </div>
        </form>
    </div>

    <div class="card" style="margin-top:14px;">
        <?php if (!$logs): ?>
            <p style="color:#64748b;margin:0;">No logs found.</p>
        <?php else: ?>
            <div class="logs-container">
                <?php foreach ($logs as $log): ?>
                    <div class="log-item">
                        <div class="log-info">
                            <span class="visitor-name"><?= e($log['visitor_name']) ?></span>
                            <span class="house-num">House #<?= e($log['house_number']) ?></span>
                            <small style="color:#64748b;display:block;margin-top:4px;">
                                Resident: <?= e($log['resident_name']) ?> • Code: <?= e($log['access_code']) ?> • Status: <?= e($log['status']) ?>
                            </small>
                            <small style="color:#94a3b8;display:block;margin-top:2px;">
                                Created: <?= e($log['created_at']) ?> • Valid until: <?= e($log['valid_until']) ?>
                            </small>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
