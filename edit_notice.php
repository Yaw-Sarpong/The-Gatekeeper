<?php
// edit_notice.php
require 'db.php';
require 'helpers.php';

// 1. Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'] ?? null;
$message = '';

// 2. Fetch Existing Data
if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM notices WHERE id = ?");
    $stmt->execute([$id]);
    $notice = $stmt->fetch();
}

if (!$id || !$notice) {
    header("Location: admin_dashboard.php");
    exit;
}

// 3. Handle Update Submission
if (isset($_POST['update_notice'])) {
    csrf_validate();
    $title = trim($_POST['title']);
    $msg = trim($_POST['message']);
    
    // Handle Image Replacement (Optional)
    $image_path = $notice['image_path']; // Default to old image
    if (isset($_FILES['attachment']) && !empty($_FILES['attachment']['name'])) {
        ensure_upload_dir('uploads');
        [$ok, $uploadErr] = validate_image_upload($_FILES['attachment']);
        if ($ok) {
            $safeOriginal = sanitize_filename((string)$_FILES['attachment']['name']);
            $target_dir = "uploads/";
            $file_name = time() . "_" . $safeOriginal;
            $target_file = $target_dir . $file_name;
            if (move_uploaded_file($_FILES["attachment"]["tmp_name"], $target_file)) {
                // Delete old image if it exists and is inside uploads
                if (!empty($image_path) && is_string($image_path) && str_starts_with($image_path, 'uploads/') && file_exists($image_path)) {
                    unlink($image_path);
                }
                $image_path = $target_file;
            } else {
                $message = 'Failed to save uploaded image.';
            }
        } else {
            $message = $uploadErr;
        }
    }

    if ($message !== '') {
        // Stay on page if upload validation fails
    } else {

        $stmt = $pdo->prepare("UPDATE notices SET title = ?, message = ?, image_path = ? WHERE id = ?");
        $stmt->execute([$title, $msg, $image_path, $id]);

        header("Location: admin_dashboard.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Notice</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="max-width: 600px; margin-top: 50px;">
        <div class="card">
            <h2>✏️ Edit Announcement</h2>
            <?php if ($message): ?>
                <div class="alert alert-danger" style="margin-bottom: 15px;">
                    <?= e($message) ?>
                </div>
            <?php endif; ?>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="title" value="<?= e($notice['title']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Message</label>
                    <textarea name="message" rows="4" required><?= e($notice['message']) ?></textarea>
                </div>
                
                <div class="form-group">
                    <label>Replace Image (Optional)</label>
                    <?php if($notice['image_path']): ?>
                        <div style="margin-bottom: 10px;">
                            <img src="<?= e($notice['image_path']) ?>" style="width: 100px; height: auto; border-radius: 4px;">
                            <br><small>Current Image</small>
                        </div>
                    <?php endif; ?>
                    <input type="file" name="attachment" accept="image/*">
                </div>

                <div style="display:flex; gap:10px;">
                    <button type="submit" name="update_notice" class="btn">Update Notice</button>
                    <a href="admin_dashboard.php" class="btn" style="background: #64748b;">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>