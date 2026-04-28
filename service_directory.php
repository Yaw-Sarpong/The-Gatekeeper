<?php
// 1. INCLUDE DATABASE CONNECTION
// This file contains the $pdo variable which connects us to the MySQL database.
require 'db.php';
require 'helpers.php';

// 2. SECURITY CHECK
// We start the session to access $_SESSION variables.
// If the user is not logged in (user_id is missing), we redirect them to the login page (index.php).
// exit; stops the script from running further to prevent unauthorized access.
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    csrf_validate();
}

// Store the logged-in user's ID for later use (like submitting reviews).
$user_id = $_SESSION['user_id'];
$message = '';      // Variable to hold success messages
$search_term = '';  // Variable to hold what the user typed in the search bar

// 3. FETCH WORKERS FROM DATABASE (WITH SEARCH LOGIC)
// (WITH SEARCH LOGIC)
// Start building the SQL query.
// We select all columns from service_providers (sp.*).
// We calculate the Average Rating: ROUND(AVG(sr.rating), 1) rounds it to 1 decimal place (e.g., 4.5).
// We count how many reviews exist: COUNT(sr.id).
// LEFT JOIN ensures we see workers even if they have ZERO reviews.
$sql = "
    SELECT sp.*, ROUND(AVG(sr.rating), 1) as avg_rating, COUNT(sr.id) as review_count
    FROM service_providers sp
    LEFT JOIN service_reviews sr ON sp.id = sr.provider_id
";

// Variable to hold data for the ? placeholders
$params = [];

// CHECK IF USER IS SEARCHING
// If $_GET['search'] exists and is not empty...
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search_term = trim($_GET['search']); // Clean the input
    
    // Append a WHERE clause to the SQL query.
    // We search across Name OR Category OR Description.
    // LIKE operator allows partial matches.
    $sql .= " WHERE sp.name LIKE ? OR sp.category LIKE ? OR sp.description LIKE ?";
    
    // Create the search pattern (e.g., %plumber% finds "The Plumber" or "Plumbers")
    $term = "%$search_term%";
    
    // Add the search term 3 times to the params array (one for each ?)
    $params = [$term, $term, $term];
}

// Finish the SQL query
// GROUP BY sp.id is required because we are using aggregate functions (AVG, COUNT).
// ORDER BY sp.name ASC sorts the list alphabetically A-Z.
$sql .= " GROUP BY sp.id ORDER BY sp.name ASC";

// Prepare and Execute the final query
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$providers = $stmt->fetchAll(); // Store all results in the $providers variable
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link rel="manifest" href="manifest.json">
<meta name="theme-color" content="#0f172a">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta charset="UTF-8">
    <link rel="stylesheet" href="assets/css/app_chrome.css">
    <link rel="stylesheet" href="assets/css/app_chrome.css">

    <title>Service Directory - GateKeeper</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* GRID LAYOUT: Creates a responsive grid where cards auto-fit the screen */
        .provider-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }
        
        /* CARD STYLING: Makes each worker look like a distinct card */
        .provider-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border: 1px solid #e2e8f0;
        }
        
        /* BADGE: Styling for the category (e.g., PLUMBER) */
        .category-badge {
            background: #e0f2fe;
            color: #0284c7;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.8em;
            text-transform: uppercase;
            font-weight: bold;
        }
        
        /* SEARCH BAR STYLES */
        .search-container {
            margin-bottom: 30px;
            display: flex; /* Aligns input and button side-by-side */
            gap: 10px;
        }
        .search-input {
            flex: 1; /* Takes up all available space */
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 1rem;
        }
    </style>
</head>
<body>

    <nav style="background: white; padding: 15px 20px; border-bottom: 1px solid #ddd; display: flex; justify-content: space-between; align-items: center;">
        <h3 style="margin:0; color: var(--primary);">🛠️ Community Services</h3>
        <div>
            <?php
              $role = $_SESSION['role'] ?? 'resident';
              $dash = ($role === 'admin') ? 'admin_dashboard.php' : (($role === 'security') ? 'security_dashboard.php' : 'resident_dashboard.php');
            ?>
            <a href="<?= $dash ?>" class="btn" style="background: var(--secondary);">Back to Dashboard</a>
        </div>
    </nav>

    <div class="container" style="margin-top: 30px;">
        
        <?php if($message): ?>
            <div style="background: #dcfce7; color: #166534; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <?= e($message) ?>
            </div>
        <?php endif; ?>

        <div class="card" style="padding: 20px;">
            <form method="GET" class="search-container" style="margin:0;">
                <input type="text" name="search" class="search-input" placeholder="Search by name, category (e.g. Plumber), or keyword..." value="<?= e($search_term) ?>">
                <button type="submit" class="btn" style="padding: 12px 25px;">Search</button>
                
                <?php if($search_term): ?>
                    <a href="service_directory.php" class="btn" style="background: #ef4444; display:flex; align-items:center;">Clear</a>
                <?php endif; ?>
            </form>
        </div>

        <h3 style="margin-bottom: 15px; color: #64748b;">
            <?php if($search_term): ?>
                Searching for "<?= htmlspecialchars($search_term) ?>" (<?= count($providers) ?> found)
            <?php else: ?>
                All Providers
            <?php endif; ?>
        </h3>

        <div class="provider-grid">
            <?php if(count($providers) > 0): ?>
                <?php foreach ($providers as $worker): ?>
                    <div class="provider-card" style="cursor:pointer;" onclick="location.href='service_provider.php?id=<?= (int)$worker['id'] ?>'">

                        <?php if (!empty($worker['image_path'])): ?>
                            <img src="<?= e($worker['image_path']) ?>"
                                 alt="<?= e($worker['name']) ?>"
                                 style="width:100%;max-height:220px;object-fit:cover;border-radius:12px;border:1px solid #e2e8f0;margin-bottom:12px;">
                        <?php endif; ?>

                        <div style="display:flex; justify-content:space-between; align-items:start; gap:10px;">
                            <div>
                                <h3 style="margin: 0;"><?= e($worker['name']) ?></h3>
                                <span class="category-badge"><?= e($worker['category']) ?></span>

                                <?php if (!empty($worker['phone_number'])): ?>
                                    <div style="margin-top:8px;">
                                        <a href="tel:<?= e($worker['phone_number']) ?>" style="text-decoration:none;color:#2563eb;font-weight:700;">
                                            📞 <?= e($worker['phone_number']) ?>
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div style="text-align:right; min-width:110px;">
                                <div class="stars" style="color:#eab308;">
                                    <?php
                                        $rating = $worker['avg_rating'] ?? 0;
                                        $full = (int)floor((float)$rating);
                                        for ($i=1; $i<=5; $i++) {
                                            echo ($i <= $full) ? "★" : "☆";
                                        }
                                    ?>
                                </div>
                                <small style="color:#64748b;">
                                    <?= e($worker['avg_rating'] ?: '—') ?> (<?= (int)$worker['review_count'] ?>)
                                </small>

                                <div style="margin-top:10px;">
                                    <span class="badge" style="background:#0f172a;color:#fff;">Open</span>
                                </div>
                            </div>
                        </div>

                        <?php if (!empty($worker['description'])): ?>
                            <p style="margin-top:12px;color:#475569;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                                <?= e($worker['description']) ?>
                            </p>
                        <?php endif; ?>

                    </div>
                <?php endforeach; ?>
            
            <?php else: ?>
                <div style="grid-column: 1 / -1; text-align: center; padding: 40px; color: #64748b;">
                    <h2>🔍 No workers found</h2>
                    <p>Try searching for a different category or name.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>