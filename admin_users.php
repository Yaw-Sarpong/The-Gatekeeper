<?php
/**
 * ADMIN: MANAGE ALL USERS
 * ------------------------------------------------------------
 * Why this page exists:
 * - Admin dashboard should stay "recent + clean".
 * - Real admins still need a full user directory to manage:
 *   - Residents
 *   - Security guards
 *   - Other admins
 *
 * Mobile-first approach:
 * - Simple filters at the top
 * - Card list (easy to tap)
 * - Clear actions (Deactivate / Activate / Delete)
 */

require 'db.php';
require 'helpers.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: index.php');
    exit;
}

$message = '';
$error = '';

// CSRF protection for all POST actions on this page
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    csrf_validate();
}

// ------------------------------------------------------------
// ACTIONS
// ------------------------------------------------------------
// 1) Toggle resident status (active/suspended/moved_out)
if (isset($_POST['set_resident_status'])) {
    $user_id = (int)($_POST['user_id'] ?? 0);
    $status  = (string)($_POST['resident_status'] ?? 'active');

    if ($user_id > 0 && in_array($status, ['active','suspended','moved_out'], true)) {
        $stmt = $pdo->prepare("UPDATE users SET resident_status = ? WHERE id = ? AND role = 'resident'");
        $stmt->execute([$status, $user_id]);
        $message = 'Resident status updated.';
    } else {
        $error = 'Invalid status update request.';
    }
}

// 2) Delete user (removes from all linked tables due to FK cascades)
if (isset($_POST['delete_user'])) {
    $user_id = (int)($_POST['user_id'] ?? 0);

    // Safety: prevent deleting yourself (accidental lockout)
    if ($user_id === (int)$_SESSION['user_id']) {
        $error = "You can't delete your own admin account while logged in.";
    } elseif ($user_id > 0) {
        $stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
        $stmt->execute([$user_id]);
        $message = 'User deleted.';
    }
}

// ------------------------------------------------------------
// FILTERS (GET)
// ------------------------------------------------------------
$q        = trim((string)($_GET['q'] ?? ''));
$role     = (string)($_GET['role'] ?? 'all');
$rstatus  = (string)($_GET['rstatus'] ?? 'all');

$whereParts = [];
$params = [];

if ($q !== '') {
    // Search common fields (name, email, house, resident id)
    $whereParts[] = "(full_name LIKE ? OR email LIKE ? OR house_number LIKE ? OR resident_identity LIKE ?)";
    $params[] = "%{$q}%";
    $params[] = "%{$q}%";
    $params[] = "%{$q}%";
    $params[] = "%{$q}%";
}

if (in_array($role, ['admin','resident','security'], true)) {
    $whereParts[] = 'role = ?';
    $params[] = $role;
}

// Resident status filter applies only to residents
if (in_array($rstatus, ['active','suspended','moved_out'], true)) {
    $whereParts[] = "(role = 'resident' AND resident_status = ?)";
    $params[] = $rstatus;
}

$where = $whereParts ? ('WHERE ' . implode(' AND ', $whereParts)) : '';

$stmt = $pdo->prepare("SELECT * FROM users $where ORDER BY created_at DESC");
$stmt->execute($params);
$users = $stmt->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Manage Users - Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container" style="max-width:1100px;">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;">
        <h2 style="margin:0;">👥 Manage Users</h2>
        <a class="btn" href="admin_dashboard.php" style="padding:10px 12px;background:#64748b;">← Back</a>
    </div>

    <?php if ($message): ?>
        <div class="success"><?= e($message) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="error"><?= e($error) ?></div>
    <?php endif; ?>

    <!-- Filters -->
    <div class="card" style="margin-top:14px;">
        <form method="GET" style="display:grid;grid-template-columns:repeat(2, minmax(0,1fr));gap:12px;align-items:end;">
            <div style="grid-column:1/-1;">
                <label style="color:#475569;font-weight:800;display:block;margin-bottom:6px;">Search</label>
                <input type="text" name="q" value="<?= e($q) ?>" placeholder="Name, email, house, resident ID" style="width:100%;padding:10px;border-radius:12px;border:1px solid #e2e8f0;">
            </div>

            <div>
                <label style="color:#475569;font-weight:800;display:block;margin-bottom:6px;">Role</label>
                <select name="role" style="width:100%;padding:10px;border-radius:12px;border:1px solid #e2e8f0;">
                    <option value="all" <?= $role==='all'?'selected':'' ?>>All</option>
                    <option value="resident" <?= $role==='resident'?'selected':'' ?>>Residents</option>
                    <option value="security" <?= $role==='security'?'selected':'' ?>>Security</option>
                    <option value="admin" <?= $role==='admin'?'selected':'' ?>>Admins</option>
                </select>
            </div>

            <div>
                <label style="color:#475569;font-weight:800;display:block;margin-bottom:6px;">Resident status</label>
                <select name="rstatus" style="width:100%;padding:10px;border-radius:12px;border:1px solid #e2e8f0;">
                    <option value="all" <?= $rstatus==='all'?'selected':'' ?>>All</option>
                    <option value="active" <?= $rstatus==='active'?'selected':'' ?>>Active</option>
                    <option value="suspended" <?= $rstatus==='suspended'?'selected':'' ?>>Suspended</option>
                    <option value="moved_out" <?= $rstatus==='moved_out'?'selected':'' ?>>Moved out</option>
                </select>
            </div>

            <div style="grid-column:1/-1;display:flex;gap:10px;flex-wrap:wrap;">
                <button class="btn" type="submit" style="padding:10px 12px;">Apply</button>
                <a class="btn" href="admin_users.php" style="padding:10px 12px;background:#f1f5f9;color:#0f172a;border:1px solid #e2e8f0;">Reset</a>
            </div>
        </form>
        <small style="color:#64748b;display:block;margin-top:10px;">Tip: Search by Resident ID like <strong>GK-RES-000123</strong>.</small>
    </div>

    <!-- User list -->
    <div class="card" style="margin-top:14px;">
        <?php if (!$users): ?>
            <p style="color:#64748b;margin:0;">No users found.</p>
        <?php else: ?>
            <div class="logs-container">
                <?php foreach ($users as $u): ?>
                    <?php
                        $isResident = ($u['role'] === 'resident');
                        $status = $isResident ? (string)($u['resident_status'] ?? 'active') : '';
                        $identity = $isResident ? (string)($u['resident_identity'] ?? '') : '';
                    ?>

                    <div class="log-item" style="align-items:flex-start;">
                        <div class="log-info" style="gap:6px;">
                            <span class="visitor-name"><?= e($u['full_name']) ?></span>
                            <small style="color:#64748b;display:block;"><?= e($u['email']) ?></small>

                            <small style="color:#475569;display:block;margin-top:6px;">
                                Role: <strong><?= e($u['role']) ?></strong>
                                <?php if ($isResident): ?>
                                    • House: <strong><?= e($u['house_number'] ?: '—') ?></strong>
                                <?php endif; ?>
                            </small>

                            <?php if ($isResident): ?>
                                <small style="color:#475569;display:block;">
                                    Resident ID: <strong><?= e($identity ?: 'Not issued') ?></strong>
                                </small>
                            <?php endif; ?>
                        </div>

                        <div style="display:flex;flex-direction:column;gap:10px;min-width:180px;">
                            <?php if ($isResident): ?>
                                <form method="POST" style="display:flex;gap:8px;align-items:center;">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">

                                    <select name="resident_status" style="flex:1;padding:10px;border-radius:12px;border:1px solid #e2e8f0;">
                                        <option value="active" <?= $status==='active'?'selected':'' ?>>Active</option>
                                        <option value="suspended" <?= $status==='suspended'?'selected':'' ?>>Suspended</option>
                                        <option value="moved_out" <?= $status==='moved_out'?'selected':'' ?>>Moved out</option>
                                    </select>

                                    <button class="btn" type="submit" name="set_resident_status" style="padding:10px 12px;">Save</button>
                                </form>
                            <?php endif; ?>

                            <form method="POST" onsubmit="return confirm('Delete this user? This will remove their linked data too.');">
                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
                                <button class="btn" type="submit" name="delete_user" style="width:100%;padding:10px 12px;background:#ef4444;">Delete</button>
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
