<?php
/**
 * SERVICE PROVIDER PROFILE (Resident-facing)
 * ------------------------------------------------------------
 * Requirements implemented:
 * - When resident clicks a provider on directory -> open this page.
 * - Show provider info + multiple images + reviews.
 * - Allow resident to post a review (1-5 stars + comment).
 *
 * Notes:
 * - Mobile-first UI for phone users.
 * - Image gallery supports multiple images via service_images table.
 */

require 'db.php';
require 'helpers.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    csrf_validate();
}

$user_id = (int)$_SESSION['user_id'];
$provider_id = (int)($_GET['id'] ?? 0);

if ($provider_id <= 0) {
    http_response_code(400);
    die("Missing provider id.");
}

$message = '';

// ------------------------------------------------------------
// 1) SUBMIT REVIEW
// ------------------------------------------------------------
if (isset($_POST['submit_review'])) {
    $rating = (int)($_POST['rating'] ?? 0);
    $comment = trim((string)($_POST['comment'] ?? ''));

    if ($rating < 1 || $rating > 5 || $comment === '') {
        $message = "Please provide a rating (1–5) and a short comment.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO service_reviews (provider_id, resident_id, rating, comment) VALUES (?, ?, ?, ?)");
        $stmt->execute([$provider_id, $user_id, $rating, $comment]);
        $message = "Review submitted!";
    }
}

// ------------------------------------------------------------
// 2) FETCH PROVIDER
// ------------------------------------------------------------
$stmt = $pdo->prepare("
    SELECT sp.*,
           ROUND(AVG(sr.rating), 1) AS avg_rating,
           COUNT(sr.id) AS review_count
    FROM service_providers sp
    LEFT JOIN service_reviews sr ON sr.provider_id = sp.id
    WHERE sp.id = ?
    GROUP BY sp.id
    LIMIT 1
");
$stmt->execute([$provider_id]);
$provider = $stmt->fetch();

if (!$provider) {
    http_response_code(404);
    die("Provider not found.");
}

// ------------------------------------------------------------
// 3) FETCH IMAGES (MULTIPLE)
// ------------------------------------------------------------
$images = [];
try {
    $stmt = $pdo->prepare("
        SELECT image_path, is_primary
        FROM service_images
        WHERE provider_id = ?
        ORDER BY is_primary DESC, id DESC
    ");
    $stmt->execute([$provider_id]);
    $images = $stmt->fetchAll();
} catch (Throwable $e) {
    // If service_images table doesn't exist, fallback to provider.image_path
    if (!empty($provider['image_path'])) {
        $images = [['image_path' => $provider['image_path'], 'is_primary' => 1]];
    }
}

// ------------------------------------------------------------
// 4) FETCH REVIEWS (MOST RECENT FIRST)
// ------------------------------------------------------------
$stmt = $pdo->prepare("
    SELECT sr.*, u.full_name
    FROM service_reviews sr
    JOIN users u ON u.id = sr.resident_id
    WHERE sr.provider_id = ?
    ORDER BY sr.created_at DESC
");
$stmt->execute([$provider_id]);
$reviews = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?= e($provider['name']) ?> - Service Provider</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .wrap{ max-width: 820px; margin: 0 auto; padding: 14px; }
        .hero{
            background:#0b1220; border:1px solid rgba(255,255,255,.08);
            border-radius: 18px; padding: 14px;
            box-shadow: 0 10px 25px rgba(0,0,0,.25);
        }
        .top{ display:flex; gap:12px; align-items:center; flex-wrap:wrap; justify-content:space-between; }
        .title{ margin:0; color:#fff; font-size: 20px; }
        .meta{ color: rgba(255,255,255,.70); margin: 6px 0 0; font-size: 13px; }
        .pill{
            display:inline-flex; align-items:center; gap:8px;
            padding:8px 10px; border-radius: 999px;
            background: rgba(56,189,248,.12);
            border: 1px solid rgba(56,189,248,.30);
            color: #bae6fd; font-weight: 800;
        }
        .actions{ display:flex; gap:10px; flex-wrap:wrap; }
        .btn2{
            display:inline-flex; align-items:center; justify-content:center;
            padding:10px 12px; border-radius: 14px;
            text-decoration:none; font-weight:800;
            border:1px solid rgba(255,255,255,.10);
            background: rgba(255,255,255,.06);
            color:#fff;
        }
        .gallery{
            margin-top: 12px;
            display:grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }
        .gallery img{
            width:100%;
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,.10);
            object-fit: cover;
            aspect-ratio: 4/3;
        }
        @media (min-width: 720px){
            .gallery{ grid-template-columns: repeat(3, 1fr); }
        }

        .section{
            margin-top: 14px;
            background:#ffffff;
            border-radius: 18px;
            padding: 14px;
            border: 1px solid #e2e8f0;
        }
        .section h3{ margin:0 0 10px; }
        .review{
            border:1px solid #e2e8f0;
            border-radius: 14px;
            padding: 12px;
            background:#f8fafc;
        }
        .review + .review{ margin-top:10px; }
        textarea, select{
            width:100%; padding: 10px; border-radius: 12px;
            border:1px solid #e2e8f0;
        }
    </style>
</head>
<body>

<div class="wrap">
    <div class="actions" style="margin-bottom:12px;">
        <a class="btn2" href="service_directory.php">← Service Directory</a>
        <a class="btn2" href="resident_dashboard.php">🏠 Dashboard</a>
    </div>

    <?php if ($message): ?>
        <div class="success"><?= e($message) ?></div>
    <?php endif; ?>

    <div class="hero">
        <div class="top">
            <div>
                <h1 class="title"><?= e($provider['name']) ?></h1>
                <p class="meta"><?= e($provider['category']) ?> • ⭐ <?= e($provider['avg_rating'] ?: '—') ?> (<?= (int)$provider['review_count'] ?> reviews)</p>
            </div>
            <div class="pill">📞 <a href="tel:<?= e($provider['phone_number']) ?>" style="color:inherit;text-decoration:none;"><?= e($provider['phone_number']) ?></a></div>
        </div>

        <?php if (!empty($provider['description'])): ?>
            <p class="meta" style="margin-top:10px;white-space:pre-wrap;"><?= e($provider['description']) ?></p>
        <?php endif; ?>

        <?php if (!empty($images)): ?>
            <div class="gallery">
                <?php foreach ($images as $img): ?>
                    <?php $p = (string)($img['image_path'] ?? ''); ?>
                    <?php if ($p): ?>
                        <a href="<?= e($p) ?>" target="_blank" rel="noreferrer">
                            <img src="<?= e($p) ?>" alt="Service image">
                        </a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="section">
        <h3>Leave a Review</h3>
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <div class="form-group">
                <label>Rating</label>
                <select name="rating" required>
                    <option value="">Select</option>
                    <option value="5">★★★★★ (5)</option>
                    <option value="4">★★★★☆ (4)</option>
                    <option value="3">★★★☆☆ (3)</option>
                    <option value="2">★★☆☆☆ (2)</option>
                    <option value="1">★☆☆☆☆ (1)</option>
                </select>
            </div>

            <div class="form-group" style="margin-top:10px;">
                <label>Comment</label>
                <textarea name="comment" rows="3" placeholder="Share your experience..." required></textarea>
            </div>

            <button type="submit" name="submit_review" class="btn" style="margin-top:10px;width:100%;background:#2563eb;">
                Post Review
            </button>
        </form>
    </div>

    <div class="section">
        <h3>Reviews</h3>
        <?php if (!$reviews): ?>
            <p style="color:#64748b;margin:0;">No reviews yet.</p>
        <?php else: ?>
            <?php foreach ($reviews as $r): ?>
                <div class="review">
                    <strong><?= e($r['full_name']) ?></strong>
                    <small style="color:#64748b;display:block;margin-top:3px;">
                        Rating: <?= (int)$r['rating'] ?>/5 • <?= e($r['created_at']) ?>
                    </small>
                    <p style="margin:10px 0 0;white-space:pre-wrap;"><?= e($r['comment']) ?></p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
