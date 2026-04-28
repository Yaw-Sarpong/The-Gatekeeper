<?php
/**
 * ADMIN: MANAGE SERVICES (Full list)
 * ------------------------------------------------------------
 * - Add service providers
 * - Upload multiple images per provider
 * - Delete providers (and their images/reviews)
 */

require 'db.php';
require 'helpers.php';
require_once __DIR__ . '/helpers.php';


if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: index.php");
    exit;
}

$message = '';
$error = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    csrf_validate();
}

/* =========================================================
   ADD PROVIDER + MULTIPLE IMAGES
   ========================================================= */
if (isset($_POST['add_provider'])) {
    $p_name = trim((string)($_POST['p_name'] ?? ''));
    $p_cat = trim((string)($_POST['p_category'] ?? 'General'));
    $p_phone = trim((string)($_POST['p_phone'] ?? ''));
    $p_desc = trim((string)($_POST['p_desc'] ?? ''));

    if ($p_name === '' || $p_phone === '') {
        $error = "Provider name and phone are required.";
    } else {
        ensure_upload_dir('uploads');

        // 1) Primary cover image (optional)
        $cover_path = null;
        if (isset($_FILES['provider_image']) && !empty($_FILES['provider_image']['name'])) {
            [$ok, $uploadErr] = validate_image_upload($_FILES['provider_image']);
            if (!$ok) $error = $uploadErr;
            else {
                $safe = sanitize_filename((string)$_FILES['provider_image']['name']);
                $cover_path = 'uploads/' . time() . '_svc_cover_' . $safe;
                if (!move_uploaded_file($_FILES['provider_image']['tmp_name'], $cover_path)) {
                    $error = "Failed to save provider cover image.";
                }
            }
        }

        // 2) Extra gallery images (optional, multiple)
        $gallery_paths = [];
        if ($error === '' && isset($_FILES['provider_images']) && !empty($_FILES['provider_images']['name'])) {
            $files = normalize_files_array($_FILES['provider_images']);
            foreach ($files as $file) {
                // Skip empty slots
                if (empty($file['name'])) continue;

                [$ok, $uploadErr] = validate_image_upload($file);
                if (!$ok) { $error = $uploadErr; break; }

                $safe = sanitize_filename((string)$file['name']);
                $path = 'uploads/' . time() . '_svc_' . bin2hex(random_bytes(3)) . '_' . $safe;

                if (!move_uploaded_file($file['tmp_name'], $path)) {
                    $error = "Failed to save one of the gallery images.";
                    break;
                }
                $gallery_paths[] = $path;
            }
        }

        if ($error === '') {
            // ------------------------------------------------------------
            // Insert provider
            // ------------------------------------------------------------
            // IMPORTANT (backwards compatibility):
            // Some users may still be running an older DB schema where
            // service_providers DOES NOT have an `image_path` column.
            //
            // If we always include image_path in the INSERT, MySQL throws:
            //   "Unknown column 'image_path' in 'field list'"
            //
            // So we detect the column at runtime and insert accordingly.
            // Images will still be stored inside `service_images`.
            // ------------------------------------------------------------

            $hasImagePathColumn = db_column_exists($pdo, 'service_providers', 'image_path');

            if ($hasImagePathColumn) {
                $stmt = $pdo->prepare("
                    INSERT INTO service_providers (name, category, phone_number, description, image_path)
                    VALUES (?, ?, ?, ?, ?)
                ");
                $stmt->execute([$p_name, $p_cat, $p_phone, $p_desc, $cover_path]);
            } else {
                // Older schema: insert without image_path.
                $stmt = $pdo->prepare("
                    INSERT INTO service_providers (name, category, phone_number, description)
                    VALUES (?, ?, ?, ?)
                ");
                $stmt->execute([$p_name, $p_cat, $p_phone, $p_desc]);
            }
            $provider_id = (int)$pdo->lastInsertId();

            // Store images in service_images table (recommended)
            // This allows unlimited images per provider.
            try {
                if ($cover_path) {
                    $pdo->prepare("INSERT INTO service_images (provider_id, image_path, is_primary) VALUES (?, ?, 1)")
                        ->execute([$provider_id, $cover_path]);
                }
                foreach ($gallery_paths as $gp) {
                    $pdo->prepare("INSERT INTO service_images (provider_id, image_path, is_primary) VALUES (?, ?, 0)")
                        ->execute([$provider_id, $gp]);
                }
            } catch (Throwable $e) {
                // If the table doesn't exist yet, no worries — cover still works via image_path column.
            }

            $message = "Service provider added.";
        } else {
            // Cleanup uploaded files if we hit an error mid-way
            if ($cover_path && file_exists($cover_path)) @unlink($cover_path);
            foreach ($gallery_paths as $gp) if (file_exists($gp)) @unlink($gp);
        }
    }
}

/* =========================================================
   DELETE PROVIDER (and related data)
   ========================================================= */
if (isset($_POST['delete_provider'])) {
    $provider_id = (int)($_POST['provider_id'] ?? 0);
    if ($provider_id > 0) {
        // Delete all images
        try {
            $imgs = $pdo->prepare("SELECT image_path FROM service_images WHERE provider_id = ?");
            $imgs->execute([$provider_id]);
            foreach ($imgs->fetchAll() as $img) {
                $path = (string)($img['image_path'] ?? '');
                if ($path && str_starts_with($path, 'uploads/') && file_exists($path)) {
                    @unlink($path);
                }
            }
            $pdo->prepare("DELETE FROM service_images WHERE provider_id = ?")->execute([$provider_id]);
        } catch (Throwable $e) {
            // Fallback: try delete cover image only
            $stmt = $pdo->prepare("SELECT image_path FROM service_providers WHERE id = ?");
            $stmt->execute([$provider_id]);
            $p = $stmt->fetch();
            if ($p && !empty($p['image_path'])) {
                $path = (string)$p['image_path'];
                if (str_starts_with($path, 'uploads/') && file_exists($path)) @unlink($path);
            }
        }

        // Delete reviews first (if FK isn't cascading)
        $pdo->prepare("DELETE FROM service_reviews WHERE provider_id = ?")->execute([$provider_id]);
        $pdo->prepare("DELETE FROM service_providers WHERE id = ?")->execute([$provider_id]);

        $message = "Service provider removed.";
    }
}

// Fetch providers list
$providers = $pdo->query("
    SELECT sp.*,
           ROUND(AVG(sr.rating), 1) AS avg_rating,
           COUNT(sr.id) AS review_count
    FROM service_providers sp
    LEFT JOIN service_reviews sr ON sr.provider_id = sp.id
    GROUP BY sp.id
    ORDER BY sp.created_at DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Manage Services - Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container" style="max-width:1100px;">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;">
        <h2 style="margin:0;">🛠️ Manage Services</h2>
        <a class="btn" href="admin_dashboard.php" style="padding:10px 12px;background:#64748b;">← Back</a>
    </div>

    <?php if ($message): ?><div class="success"><?= e($message) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="error"><?= e($error) ?></div><?php endif; ?>

    <div class="card" style="margin-top:14px;">
        <h3 style="margin-top:0;">➕ Add Service Provider</h3>

        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

            <div class="form-group">
                <label>Name</label>
                <input type="text" name="p_name" required>
            </div>

            <div class="form-group">
                <label>Category</label>
                <select name="p_category">
                    <option>Plumber</option>
                    <option>Electrician</option>
                    <option>Cleaner</option>
                    <option>Carpenter</option>
                    <option>Mechanic</option>
                    <option>General</option>
                </select>
            </div>

            <div class="form-group">
                <label>Phone</label>
                <input type="text" name="p_phone" required>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="p_desc" rows="3" placeholder="Short description..."></textarea>
            </div>

            <div class="form-group">
                <label>Cover Image (optional)</label>
                <input type="file" name="provider_image" accept="image/*">
            </div>

            <div class="form-group">
                <label>Gallery Images (optional, multiple)</label>
                <input type="file" name="provider_images[]" accept="image/*" multiple>
                <small style="color:#64748b;">Residents will see these images when they open the provider page.</small>
            </div>

            <button type="submit" name="add_provider" class="btn" style="width:100%;">Add Provider</button>
        </form>
    </div>

    <div class="card" style="margin-top:14px;">
        <h3 style="margin-top:0;">📚 All Providers</h3>

        <?php if (!$providers): ?>
            <p style="color:#64748b;margin:0;">No providers yet.</p>
        <?php else: ?>
            <div class="logs-container">
                <?php foreach ($providers as $p): ?>
                    <div class="log-item" style="align-items:flex-start;">
                        <div class="log-info">
                            <strong class="visitor-name"><?= e($p['name']) ?></strong>
                            <small style="display:block;color:#64748b;margin-top:4px;">
                                <?= e($p['category']) ?> • <?= e($p['phone_number']) ?> • ⭐ <?= e($p['avg_rating'] ?: '—') ?> (<?= (int)$p['review_count'] ?>)
                            </small>

                            <?php if (!empty($p['image_path'])): ?>
                                <img src="<?= e($p['image_path']) ?>" alt="Cover" style="margin-top:10px;width:100%;max-width:420px;border-radius:14px;border:1px solid #e2e8f0;">
                            <?php endif; ?>

                            <div style="margin-top:10px;display:flex;gap:10px;flex-wrap:wrap;">
                                <a class="btn" href="service_provider.php?id=<?= (int)$p['id'] ?>" style="background:#2563eb;">View Provider Page</a>

                                <form method="POST" style="margin:0;" onsubmit="return confirm('Delete this provider and all images/reviews?');">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="provider_id" value="<?= (int)$p['id'] ?>">
                                    <button type="submit" name="delete_provider" class="btn" style="background:#ef4444;">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
</div>

</body>
</html>
