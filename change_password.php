<?php
// ==========================================
// 1. SETUP & SECURITY
// ==========================================
require 'db.php';
require 'helpers.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$message = '';

// ==========================================
// 2. CHECK USER STATUS & ROLE
// ==========================================

// We need to check if this is a Forced change or a Voluntary change
$stmt = $pdo->prepare("SELECT needs_password_change, role FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$current_user = $stmt->fetch();

$is_forced = $current_user['needs_password_change']; // 1 = Forced, 0 = Voluntary
$user_role = $current_user['role'];

// Determine where the "Back" button should go
$back_link = 'index.php'; // Default fallback
if ($user_role === 'resident') {
    $back_link = 'resident_dashboard.php';
} elseif ($user_role === 'security') {
    $back_link = 'security_dashboard.php';
} elseif ($user_role === 'admin') {
    $back_link = 'admin_dashboard.php';
}

// ==========================================
// 3. HANDLE FORM SUBMISSION
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validate();
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];

    if (strlen($new_pass) < 6) {
        $message = "⚠️ Password must be at least 6 characters.";
    } elseif ($new_pass !== $confirm_pass) {
        $message = "⚠️ Passwords do not match.";
    } else {
        // Hash the new password
        $hashed = password_hash($new_pass, PASSWORD_DEFAULT);

        // Update DB: Set new password AND turn off the 'needs_password_change' flag
        $stmt = $pdo->prepare("UPDATE users SET password = ?, needs_password_change = 0 WHERE id = ?");
        $stmt->execute([$hashed, $user_id]);

        // Redirect to the correct dashboard
        header("Location: $back_link");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Change Password - GateKeeper</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-wrapper">
        <div class="card login-card">
            
            <h2 style="text-align: center;">🔐 Security Update</h2>
            
            <?php if($is_forced): ?>
                <p style="text-align: center; color: #ef4444; font-weight: bold;">
                    Action Required: You are using a temporary password. Please set a new one.
                </p>
            <?php else: ?>
                <p style="text-align: center; color: #666;">
                    Update your password to keep your account secure.
                </p>
            <?php endif; ?>

            <?php if($message): ?>
                <div style="background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 6px; margin-bottom: 15px; text-align: center;">
                    <?= htmlspecialchars($message) ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <div class="form-group">
                    <label>New Password</label>
                    <input type="password" name="new_password" required placeholder="Min 6 characters">
                </div>
                <div class="form-group">
                    <label>Confirm New Password</label>
                    <input type="password" name="confirm_password" required placeholder="Retype password">
                </div>
                
                <div style="display: flex; gap: 10px; flex-direction: column;">
                    
                    <button type="submit" class="btn" style="width: 100%;">Update Password</button>

                    <?php if ($is_forced): ?>
                        <a href="logout.php" class="btn" style="background: #ef4444; text-align: center;">Logout</a>
                    <?php else: ?>
                        <a href="<?= $back_link ?>" class="btn" style="background: #94a3b8; text-align: center;">Cancel / Back</a>
                    <?php endif; ?>
                    
                </div>
            </form>

        </div>
    </div>
</body>
</html>