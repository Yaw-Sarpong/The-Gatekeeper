<?php
// ==========================================
// 1. DATABASE CONNECTION & SESSION SETUP
// ==========================================

// Include the database connection file.
// This file ($pdo) allows us to talk to the MySQL database.
require 'db.php';
require 'helpers.php';
require_once __DIR__ . '/helpers.php'; 

/**
 * Admin Dashboard
 * UI-only changes were added elsewhere, but this page also needs shared helpers.
 * This include provides generate_resident_identity() and other shared functions.
 */


// Any other PHP logic here (session checks, DB, etc.)




// Check if the user is logged in.
// We look for 'user_id' in the session. If it's missing, they aren't logged in.
// We also check if their role is strictly 'admin'.
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    // If not an admin, kick them back to the login page (index.php).
    header("Location: index.php");
    exit; // Stop the script here so no unauthorized code runs.
}

// Initialize variables to store messages (Green success / Red error).
$message = '';
$error = '';

// One CSRF check covers all POST actions on this page.
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    csrf_validate();
}

// ==========================================
// 2. FORM HANDLERS (LOGIC)
// ==========================================

// --- A. ADD NEW USER LOGIC ---
// Triggered when the "Create User" button (name="add_user") is clicked.
if (isset($_POST['add_user'])) {
    /* =========================================================
       ADMIN: CREATE USER (Resident / Security / Admin)
       ---------------------------------------------------------
       Upgrade added:
       - When role is "resident", we automatically issue:
         * resident_identity (PRIMARY ID shown to guards)
         * resident_qr_token  (BACKUP QR token)
         * resident_status    (active by default)
         * id_issued_at       (timestamp)
         * optional profile photo
       ========================================================= */

    // 1) Basic fields
    $name = trim((string)($_POST['full_name'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $role = (string)($_POST['role'] ?? 'resident');

    // 2) Resident-only fields
    $house = ($role === 'resident') ? trim((string)($_POST['house_number'] ?? '')) : null;
    $phone = ($role === 'resident') ? trim((string)($_POST['phone_number'] ?? '')) : null;

    // 3) Validate
    if ($name === '' || $email === '') {
        $error = "Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif ($role === 'resident' && ($house === null || $house === '')) {
        $error = "House number is required for residents.";
    } else {

        // 4) Default password for newly created users
        // IMPORTANT: In real production, you can generate a random password
        // and send it to the user. For this project we keep it simple.
        $default_pass = password_hash("123456", PASSWORD_DEFAULT);

        // 5) Optional resident profile photo upload (mobile-friendly ID card)
        $profile_photo_path = null;
        if ($role === 'resident' && isset($_FILES['profile_photo']) && !empty($_FILES['profile_photo']['name'])) {
            ensure_upload_dir('uploads');
            [$ok, $uploadErr] = validate_image_upload($_FILES['profile_photo']);
            if (!$ok) {
                $error = $uploadErr;
            } else {
                $safeOriginal = sanitize_filename((string)$_FILES['profile_photo']['name']);
                $target_dir = 'uploads/';
                $file_name = time() . '_resident_' . $safeOriginal;
                $target_file = $target_dir . $file_name;

                if (move_uploaded_file($_FILES['profile_photo']['tmp_name'], $target_file)) {
                    $profile_photo_path = $target_file;
                } else {
                    $error = 'Failed to save uploaded resident photo.';
                }
            }
        }

        // Only continue if there is no upload/validation error
        if ($error === '') {
            try {
                /**
                 * Insert the user first.
                 * Then we can build the resident_identity from the numeric ID.
                 */
                $stmt = $pdo->prepare("
                    INSERT INTO users (full_name, email, password, role, house_number, phone_number, profile_photo, resident_status, id_issued_at)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");

                // Resident status only makes sense for residents; null for other roles
                $residentStatus = ($role === 'resident') ? 'active' : null;
                $issuedAt = ($role === 'resident') ? date('Y-m-d H:i:s') : null;

                $stmt->execute([$name, $email, $default_pass, $role, $house, $phone, $profile_photo_path, $residentStatus, $issuedAt]);

                // If resident, issue identity + QR token (generated after insert)
                if ($role === 'resident') {
                    $newId = (int)$pdo->lastInsertId();

                    $residentIdentity = generate_resident_identity($newId); // PRIMARY ID
                    $qrToken = generate_qr_token(); // BACKUP token (QR)

                    $stmt2 = $pdo->prepare("
                        UPDATE users
                        SET resident_identity = ?, resident_qr_token = ?
                        WHERE id = ?
                        LIMIT 1
                    ");
                    $stmt2->execute([$residentIdentity, $qrToken, $newId]);
                }

                $message = "User '$name' added successfully. Default password: 123456";
            } catch (PDOException $e) {
                // Cleanup uploaded photo if user creation fails
                if ($profile_photo_path && str_starts_with($profile_photo_path, 'uploads/') && file_exists($profile_photo_path)) {
                    @unlink($profile_photo_path);
                }
                $error = "Error: This email might already exist.";
            }
        }
    }
}
// =============================
// ADMIN: SEND FEEDBACK
// =============================
if (isset($_POST['send_feedback'])) {
    $complaint_id = (int) $_POST['complaint_id'];
    $feedback = trim($_POST['feedback']);

    if ($complaint_id > 0 && $feedback !== '') {
        $stmt = $pdo->prepare("
            INSERT INTO complaint_feedback (complaint_id, admin_id, feedback)
            VALUES (?, ?, ?)
        ");
        $stmt->execute([$complaint_id, $_SESSION['user_id'], $feedback]);

        $message = "Feedback sent!";
    }
}

// =============================
// ADMIN: RESOLVE OR DELETE A COMPLAINT
// =============================
if (isset($_POST['resolve_complaint'])) {
    $complaint_id = (int)($_POST['complaint_id'] ?? 0);
    if ($complaint_id > 0) {
        $stmt = $pdo->prepare("UPDATE complaints SET status = 'resolved' WHERE id = ?");
        $stmt->execute([$complaint_id]);
        $message = "Complaint marked as resolved.";
    }
}

if (isset($_POST['delete_complaint'])) {
    $complaint_id = (int)($_POST['complaint_id'] ?? 0);
    if ($complaint_id > 0) {
        // Delete feedback first (if FK isn't ON DELETE CASCADE)
        $stmt = $pdo->prepare("DELETE FROM complaint_feedback WHERE complaint_id = ?");
        $stmt->execute([$complaint_id]);

        $stmt = $pdo->prepare("DELETE FROM complaints WHERE id = ?");
        $stmt->execute([$complaint_id]);
        $message = "Complaint deleted.";
    }
}


// --- B. HANDLE POST ANNOUNCEMENT (WITH IMAGE) ---
// Triggered when "Post" button (name="post_notice") is clicked.
if (isset($_POST['post_notice'])) {
    $title = trim((string)$_POST['title']);
    $msg = trim((string)$_POST['message']);
    $cat = (string)($_POST['category'] ?? 'General');
    
    // FIX: Get the ID of the logged-in admin
    $admin_id = $_SESSION['user_id']; 
    
    $image_path = null; // Default: No image.

    // Check if a file was uploaded without errors.
    if (isset($_FILES['attachment']) && !empty($_FILES['attachment']['name'])) {
        ensure_upload_dir('uploads');

        [$ok, $uploadErr] = validate_image_upload($_FILES['attachment']);
        if (!$ok) {
            $error = $uploadErr;
        } else {
            $safeOriginal = sanitize_filename((string)$_FILES['attachment']['name']);
            $target_dir = 'uploads/';
            $file_name = time() . '_' . $safeOriginal;
            $target_file = $target_dir . $file_name;
            if (move_uploaded_file($_FILES['attachment']['tmp_name'], $target_file)) {
                $image_path = $target_file;
            } else {
                $error = 'Failed to save uploaded image.';
            }
        }
    }

    if ($error !== '') {
        // Do not post if there is an upload/validation error.
    } else {

    // FIX: Modified SQL to include 'created_by'
    // We added ", created_by" to the columns and ", ?" to the values.
        $stmt = $pdo->prepare("INSERT INTO notices (title, message, category, image_path, created_by) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$title, $msg, $cat, $image_path, $admin_id]);
        $message = "Announcement posted successfully!";
    }
}

// --- C. DELETE ANNOUNCEMENT LOGIC ---
// Triggered when "Del" button is clicked.
if (isset($_POST['delete_notice'])) {
    $notice_id = $_POST['notice_id'];
    
    // 1. Find the image path first so we can delete the actual file.
    $stmt = $pdo->prepare("SELECT image_path FROM notices WHERE id = ?");
    $stmt->execute([$notice_id]);
    $n = $stmt->fetch();
    
    // 2. If an image exists, delete it from the server folder (unlink).
    if ($n && !empty($n['image_path'])) {
        $path = (string)$n['image_path'];
        // Safety: only delete files inside the uploads folder
        if (str_starts_with($path, 'uploads/') && file_exists($path)) {
            unlink($path);
        }
    }

    // 3. Delete the record from the database.
    $stmt = $pdo->prepare("DELETE FROM notices WHERE id = ?");
    $stmt->execute([$notice_id]);
    $message = "Announcement deleted.";
}



// --- D. ADD SERVICE WORKER LOGIC ---
if (isset($_POST['add_provider'])) {
    $p_name = trim($_POST['p_name']);
    $p_cat = $_POST['p_category'];
    $p_phone = $_POST['p_phone'];
    $p_desc = $_POST['p_desc'];

    $provider_image_path = null;
    if (isset($_FILES['provider_image']) && !empty($_FILES['provider_image']['name'])) {
        ensure_upload_dir('uploads');
        [$ok, $uploadErr] = validate_image_upload($_FILES['provider_image']);
        if (!$ok) {
            $error = $uploadErr;
        } else {
            $safeOriginal = sanitize_filename((string)$_FILES['provider_image']['name']);
            $target_dir = 'uploads/';
            $file_name = time() . '_svc_' . $safeOriginal;
            $target_file = $target_dir . $file_name;
            if (move_uploaded_file($_FILES['provider_image']['tmp_name'], $target_file)) {
                $provider_image_path = $target_file;
            } else {
                $error = 'Failed to save uploaded provider image.';
            }
        }
    }

    if ($error === '') {
        // Some databases may not yet have image_path column; try-with-image then fallback.
        try {
            $stmt = $pdo->prepare("INSERT INTO service_providers (name, category, phone_number, description, image_path) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$p_name, $p_cat, $p_phone, $p_desc, $provider_image_path]);
        } catch (PDOException $e) {
            $stmt = $pdo->prepare("INSERT INTO service_providers (name, category, phone_number, description) VALUES (?, ?, ?, ?)");
            $stmt->execute([$p_name, $p_cat, $p_phone, $p_desc]);
        }
        $message = "Worker added successfully.";
    }
}

// --- E. DELETE SERVICE PROVIDER ---
if (isset($_POST['delete_provider'])) {
    $provider_id = (int)($_POST['provider_id'] ?? 0);
    if ($provider_id > 0) {
        // Try to delete image file if present
        try {
            $stmt = $pdo->prepare("SELECT image_path FROM service_providers WHERE id = ?");
            $stmt->execute([$provider_id]);
            $p = $stmt->fetch();
            if ($p && !empty($p['image_path'])) {
                $path = (string)$p['image_path'];
                if (str_starts_with($path, 'uploads/') && file_exists($path)) {
                    unlink($path);
                }
            }
        } catch (Throwable $e) {
            // If column doesn't exist, ignore.
        }

        // Delete reviews first (if FK isn't cascading)
        $stmt = $pdo->prepare("DELETE FROM service_reviews WHERE provider_id = ?");
        $stmt->execute([$provider_id]);

        $stmt = $pdo->prepare("DELETE FROM service_providers WHERE id = ?");
        $stmt->execute([$provider_id]);
        $message = "Service provider removed.";
    }
}

// --- F. CLEAR RECENT LOGS (keeps active passes) ---
if (isset($_POST['clear_logs'])) {
    $stmt = $pdo->prepare("DELETE FROM visitor_passes WHERE status <> 'active' OR valid_until < NOW()");
    $stmt->execute();
    $message = "Gate logs cleared (old/used/expired only).";
}

// =============================
// FETCH RESIDENT COMPLAINTS
// =============================
// NOTE: Replace `complaints` with the exact table name used when residents submit complaints.
// Common names: complaints, complaint_reports, issues, resident_complaints
$complaints_stmt = $pdo->prepare("
    SELECT c.*, u.full_name
    FROM complaints c
    JOIN users u ON u.id = c.resident_id
    ORDER BY c.created_at DESC
    LIMIT 5
");
$complaints_stmt->execute();
$complaints = $complaints_stmt->fetchAll();

// Complaints Count with Feedback Count
$complaints_stmt = $pdo->prepare("
  SELECT c.*, u.full_name,
         (SELECT COUNT(*) FROM complaint_feedback f WHERE f.complaint_id = c.id) AS feedback_count
  FROM complaints c
  JOIN users u ON u.id = c.resident_id
  ORDER BY c.created_at DESC
");
$complaints_stmt->execute();
$complaints = $complaints_stmt->fetchAll();


// ==========================================
// 3. FETCH DATA (For displaying lists)
// ==========================================

// Fetch recent users (Limit 10).
$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 5")->fetchAll();

// Fetch recent gate logs (Who entered recently?).
$logs = $pdo->query("
    SELECT v.*, u.house_number 
    FROM visitor_passes v 
    JOIN users u ON v.resident_id = u.id 
    ORDER BY v.created_at DESC LIMIT 5
")->fetchAll();

// Fetch all notices for the management list.
$all_notices = $pdo->query("SELECT * FROM notices ORDER BY created_at DESC")->fetchAll();

// Fetch service providers for management (delete/verify)
$all_providers = $pdo->query("SELECT * FROM service_providers ORDER BY id DESC")->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="assets/css/theme.css">

    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    
    <title>Admin Dashboard - GateKeeper</title>
    <link rel="stylesheet" href="style.css">
    
    
</head>
<body>

    <nav style="background: white; padding: 15px; border-bottom: 1px solid #ddd; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center;">
        
        <h3 style="margin:0; color: var(--primary);">GateKeeper Admin</h3>
        
        <div style="display: flex; gap: 10px; align-items: center;">
            <span>Hi, Admin</span>
            <a href="logout.php" class="btn" style="background: #ef4444; padding: 8px 12px;">🚪</a>
        </div>
    </nav>

    <div class="container" style="margin-top: 20px;">

        <?php if($message): ?>
            <div style="background: #dcfce7; color: #166534; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align:center;">
                <?= e($message) ?>
            </div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div style="background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align:center;">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <div class="admin-grid">
            
            <div>
                
                <div class="card">
                    <h3>📢 Post Announcement</h3>
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        
                        <div class="form-group">
                            <label>Category</label>
                            <select name="category">
                                <option value="General">General</option>
                                <option value="Event">Event</option>
                                <option value="Maintenance">Maintenance</option>
                                <option value="Security">Security Alert</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Title</label>
                            <input type="text" name="title" required placeholder="e.g. Pool Party">
                        </div>
                        
                        <div class="form-group">
                            <label>Message</label>
                            <textarea name="message" rows="3" required placeholder="Details..."></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label>Attach Image (Optional)</label>
                            <input type="file" name="attachment" accept="image/*" style="background: white;">
                        </div>
                        
                        <button type="submit" name="post_notice" class="btn" style="width:100%;">Post</button>
                    </form>
                </div>

                <div class="card">
                    <h3>📝 Manage Announcements</h3>
                    
                    <div class="table-responsive">
                        <table style="width: 100%; border-collapse: collapse;">
                            <thead>
                                <tr style="text-align: left; background: #f1f5f9;">
                                    <th style="padding: 10px;">Date</th>
                                    <th style="padding: 10px;">Title</th>
                                    <th style="padding: 10px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($all_notices as $notice): ?>
                                    <tr style="border-bottom: 1px solid #eee;">
                                        <td style="padding: 10px; font-size: 0.9em;"><?= date('M d', strtotime($notice['created_at'])) ?></td>
                                        <td style="padding: 10px;"><?= htmlspecialchars($notice['title']) ?></td>
                                        
                                        <td style="padding: 10px;">
                                            <div style="display: flex; gap: 5px;">
                                                <a href="edit_notice.php?id=<?= $notice['id'] ?>" class="btn" style="padding: 5px 10px; font-size: 0.8em; background: #f59e0b;">Edit</a>
                                                
                                                <form method="POST" style="margin:0;" onsubmit="return confirm('Are you sure?');">
                                                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                                    <input type="hidden" name="notice_id" value="<?= $notice['id'] ?>">
                                                    <button type="submit" name="delete_notice" class="btn" style="padding: 5px 10px; font-size: 0.8em; background: #ef4444;">Del</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

     
                <div class="card">
  <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;">
    <h3 style="margin:0;">📢 Resident Complaints</h3>
    <a href="admin_complaints.php" class="badge" style="background:#0f172a;color:#fff;text-decoration:none;">View all</a>
  </div>

  <?php if (!empty($complaints)): ?>
    <div class="logs-container">

      <?php foreach ($complaints as $c): ?>
        <div class="log-item">

          <div class="log-info">
            <strong class="visitor-name">
              <?= htmlspecialchars($c['title']) ?>
            </strong>

            <small class="house-num">
              From: <?= htmlspecialchars($c['full_name']) ?>
            </small>

            <p style="margin:6px 0 0;color:#475569;">
              <?= nl2br(htmlspecialchars($c['description'])) ?>
            </p>

            <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;margin-top:10px;">
              <span class="badge" style="background:#eef2ff;color:#1d4ed8;">
                Status: <?= htmlspecialchars($c['status'] ?? 'open') ?>
              </span>

              <form method="POST" style="margin:0;" onsubmit="return confirm('Mark this complaint as resolved?');">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="complaint_id" value="<?= (int)$c['id'] ?>">
                <button type="submit" name="resolve_complaint" class="badge" style="background:#dcfce7;color:#166534;border:none;cursor:pointer;">
                  Resolve
                </button>
              </form>

              <form method="POST" style="margin:0;" onsubmit="return confirm('Delete this complaint? This removes it from resident view too.');">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="complaint_id" value="<?= (int)$c['id'] ?>">
                <button type="submit" name="delete_complaint" class="badge" style="background:#fee2e2;color:#991b1b;border:none;cursor:pointer;">
                  Delete
                </button>
              </form>
            </div>
          </div>

          <div class="datetime-stack">
            <span class="badge">
              <?= date('M d, Y', strtotime($c['created_at'])) ?>
            </span>
          </div>

        </div>

        <!-- This is the feedback form for each complaint -->
        <details style="margin-top:10px;">
  <summary style="cursor:pointer; color:var(--primary);">
    Reply to Resident <?= isset($c['feedback_count']) ? "(Previously: " . (int)$c['feedback_count'] . ")" : "" ?>
  </summary>

  <form method="POST" style="margin-top:10px;">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <input type="hidden" name="complaint_id" value="<?= (int)$c['id'] ?>">

    <div class="form-group">
      <textarea name="feedback" rows="3" placeholder="Write feedback to the resident..." required></textarea>
    </div>

    <button type="submit" name="send_feedback" class="btn" style="width:100%;">
      Send Feedback
    </button>
  </form>
</details>


      <?php endforeach; ?>

    </div>
  <?php else: ?>
    <p style="color:#64748b;">No complaints yet.</p>
  <?php endif; ?>
</div>




                <div class="card">
                    <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;">
                        <h3 style="margin:0;">🛠️ Services (Recent)</h3>
                        <a href="admin_services.php" class="badge" style="background:#0f172a;color:#fff;text-decoration:none;">Manage all</a>
                    </div>

                    <p style="color:#64748b;margin:10px 0 0;">
                         Open <strong>Manage all</strong> to add providers and upload multiple images.
                    </p>

                    <?php if (!empty($all_providers)): ?>
                        <div class="logs-container" style="margin-top:12px;">
                            <?php foreach ($all_providers as $p): ?>
                                <div class="log-item">
                                    <div class="log-info">
                                        <span class="visitor-name"><?= e($p['name']) ?></span>
                                        <small style="color:#64748b;display:block;margin-top:3px;"><?= e($p['category']) ?> • <?= e($p['phone_number'] ?? '') ?></small>
                                    </div>
                                    <a class="badge" href="service_provider.php?id=<?= (int)$p['id'] ?>" style="background:#2563eb;color:#fff;text-decoration:none;">Open</a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p style="color:#64748b;margin:12px 0 0;">No providers added yet.</p>
                    <?php endif; ?>
                </div>
<div class="card" style="border-top: 5px solid var(--primary);">
                    <h3>➕ Add User</h3>
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <div class="form-group">
                            <label>Full Name (Username)</label>
                            <input type="text" name="full_name" required>
                        </div>
                        <div class="form-group">
                            <label>Email </label>
                            <input type="text" name="email" placeholder="e.g. yawsarpong@gmail.com" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Role</label>
                            <select name="role" id="roleSelect" onchange="toggleHouseInput()" required>
                                <option value="resident">Resident</option>
                                <option value="security">Security Guard</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        
                        <div class="form-group" id="houseGroup">
                            <label>House Number</label>
                            <input type="text" name="house_number">
                        </div>

                        <!-- Resident identity fields -->
                        <div class="form-group" id="phoneGroup">
                            <label>Phone Number (Resident)</label>
                            <input type="text" name="phone_number" placeholder="e.g. 024xxxxxxx">
                        </div>

                        <div class="form-group" id="photoGroup">
                            <label>Resident Photo </label>
                            <input type="file" name="profile_photo" accept="image/*">
                            <small style="color:#64748b;">This photo will appear on the Resident ID card.</small>
                        </div>

                        
                        <button type="submit" name="add_user" class="btn" style="width:100%;">Create User</button>

                        <!--
                          Quick navigation:
                          Admins often need to review / edit / deactivate users.
                          Keeping this link directly under the Add User form
                          makes the workflow faster (mobile-first).
                        -->
                        <a href="admin_users.php" class="btn" style="width:100%;margin-top:10px;background:#0f172a;">
                            👥 Manage All Users
                        </a>
                    </form>
                </div>

               <div class="card recent-logs-card">
    <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;">
        <h3 style="margin:0;">📖 Recent Gate Logs</h3>
        <a href="admin_logs.php" class="badge" style="background:#0f172a;color:#fff;text-decoration:none;">View all</a>

        <form method="POST" style="margin:0;" onsubmit="return confirm('Clear old/used/expired logs? Active passes will remain.');">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <button type="submit" name="clear_logs" class="badge" style="background:#f1f5f9;color:#0f172a;border:none;cursor:pointer;">
                Clear Logs
            </button>
        </form>
    </div>
    
    <div class="logs-container">
        <?php foreach($logs as $log): ?>
            <?php $timestamp = strtotime($log['created_at']); ?>
            
            <div class="log-item">
                <div class="log-info">
                    <span class="visitor-name"><?= htmlspecialchars($log['visitor_name']) ?></span>
                    <span class="house-num">House #<?= htmlspecialchars($log['house_number']) ?></span>
                </div>

                <div class="log-meta">
                    <span class="status-badge <?= strtolower($log['status']) ?>">
                        <?= htmlspecialchars($log['status']) ?>
                    </span>
                    
                    <div class="datetime-stack">
                        <span class="log-date"><?= date('M d', $timestamp) ?></span>
                        <span class="log-time"><?= date('h:i A', $timestamp) ?></span>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

        </div> </div> <script>
        // Function to show/hide the House Number input field
        function toggleHouseInput() {
            // Get the current value of the role dropdown
            var role = document.getElementById('roleSelect').value;

            // Groups only relevant for residents
            var houseGroup = document.getElementById('houseGroup');
            var phoneGroup = document.getElementById('phoneGroup');
            var photoGroup = document.getElementById('photoGroup');

            // If Resident, show the extra fields. Else, hide them.
            var showResidentFields = (role === 'resident');

            if (houseGroup) houseGroup.style.display = showResidentFields ? 'block' : 'none';
            if (phoneGroup) phoneGroup.style.display = showResidentFields ? 'block' : 'none';
            if (photoGroup) photoGroup.style.display = showResidentFields ? 'block' : 'none';
        } else {
                houseGroup.style.display = 'none';
            }
        }
        
        // Run this function immediately when page loads to set the correct state
        toggleHouseInput();
    </script>
</body>
</html>