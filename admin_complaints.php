<?php
/**
 * ADMIN: ALL COMPLAINTS (Full list)
 * ------------------------------------------------------------
 * Dashboard shows only the most recent complaints.
 * This page reveals everything + allows actions (resolve/delete/feedback).
 */

require 'db.php';
require 'helpers.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: index.php");
    exit;
}

$message = '';
$error = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    csrf_validate();
}

// ---- ACTIONS (same as dashboard) ----

// Send feedback to a complaint
if (isset($_POST['send_feedback'])) {
    $complaint_id = (int)($_POST['complaint_id'] ?? 0);
    $feedback = trim((string)($_POST['feedback'] ?? ''));

    if ($complaint_id > 0 && $feedback !== '') {
        $stmt = $pdo->prepare("
            INSERT INTO complaint_feedback (complaint_id, admin_id, feedback)
            VALUES (?, ?, ?)
        ");
        $stmt->execute([$complaint_id, (int)$_SESSION['user_id'], $feedback]);
        $message = "Feedback sent!";
    } else {
        $error = "Please type a feedback message.";
    }
}

// Resolve
if (isset($_POST['resolve_complaint'])) {
    $complaint_id = (int)($_POST['complaint_id'] ?? 0);
    if ($complaint_id > 0) {
        $stmt = $pdo->prepare("UPDATE complaints SET status = 'resolved' WHERE id = ?");
        $stmt->execute([$complaint_id]);
        $message = "Complaint marked as resolved.";
    }
}

// Delete (removes from resident view too)
if (isset($_POST['delete_complaint'])) {
    $complaint_id = (int)($_POST['complaint_id'] ?? 0);
    if ($complaint_id > 0) {
        // Delete feedback first (if FK isn't cascading)
        $pdo->prepare("DELETE FROM complaint_feedback WHERE complaint_id = ?")->execute([$complaint_id]);
        $pdo->prepare("DELETE FROM complaints WHERE id = ?")->execute([$complaint_id]);
        $message = "Complaint deleted.";
    }
}

// ---- FETCH LIST ----
$stmt = $pdo->prepare("
    SELECT c.*, u.full_name,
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
    JOIN users u ON u.id = c.resident_id
    ORDER BY c.created_at DESC
");
$stmt->execute();
$complaints = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>All Complaints - Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container" style="max-width:1100px;">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;">
        <h2 style="margin:0;">🧾 All Resident Complaints</h2>
        <a class="btn" href="admin_dashboard.php" style="padding:10px 12px;background:#64748b;">← Back</a>
    </div>

    <?php if ($message): ?>
        <div class="success"><?= e($message) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="error"><?= e($error) ?></div>
    <?php endif; ?>

    <div class="card" style="margin-top:14px;">
        <?php if (!$complaints): ?>
            <p style="color:#64748b;margin:0;">No complaints yet.</p>
        <?php else: ?>
            <div class="logs-container">
                <?php foreach ($complaints as $c): ?>
                    <div class="log-item" style="align-items:flex-start;">
                        <div class="log-info">
                            <strong class="visitor-name"><?= e($c['title']) ?></strong>
                            <small style="display:block;color:#64748b;margin-top:4px;">
                                Resident: <?= e($c['full_name']) ?> • Status: <strong><?= e($c['status']) ?></strong> • <?= e($c['created_at']) ?>
                            </small>

                            <p style="margin:10px 0 0;color:#475569;white-space:pre-wrap;"><?= e($c['description']) ?></p>

                            <div style="margin-top:10px;padding:10px;border-radius:12px;background:#f8fafc;border:1px solid #e2e8f0;">
                                <strong>Latest Admin Feedback:</strong>
                                <?php if (!empty($c['latest_feedback'])): ?>
                                    <p style="margin:6px 0 0;white-space:pre-wrap;"><?= e($c['latest_feedback']) ?></p>
                                    <?php if (!empty($c['latest_feedback_at'])): ?>
                                        <small style="color:#94a3b8;"><?= e($c['latest_feedback_at']) ?></small>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <p style="margin:6px 0 0;color:#94a3b8;">No feedback yet.</p>
                                <?php endif; ?>
                            </div>

                            <div style="margin-top:12px;display:flex;gap:10px;flex-wrap:wrap;">
                                <form method="POST" style="margin:0;">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="complaint_id" value="<?= (int)$c['id'] ?>">
                                    <button type="submit" name="resolve_complaint" class="btn" style="background:#16a34a;">Resolve</button>
                                </form>

                                <form method="POST" style="margin:0;" onsubmit="return confirm('Delete this complaint for BOTH admin and resident?');">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="complaint_id" value="<?= (int)$c['id'] ?>">
                                    <button type="submit" name="delete_complaint" class="btn" style="background:#ef4444;">Delete</button>
                                </form>
                            </div>

                            <form method="POST" style="margin-top:12px;">
                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                <input type="hidden" name="complaint_id" value="<?= (int)$c['id'] ?>">
                                <textarea name="feedback" rows="2" placeholder="Send feedback to resident..." style="width:100%;padding:10px;border-radius:12px;border:1px solid #e2e8f0;"></textarea>
                                <button type="submit" name="send_feedback" class="btn" style="margin-top:8px;background:#2563eb;">Send Feedback</button>
                            </form>

                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
