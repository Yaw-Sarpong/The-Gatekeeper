<?php
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/db.php';
require __DIR__ . '/helpers.php';

// Basic brute-force throttle (session-based)
rate_limit_or_block('login', 12, 300); // 12 attempts per 5 minutes

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validate();

    $login_input = trim((string)($_POST['login_input'] ?? ''));
    $password    = (string)($_POST['password'] ?? '');

    // Guard rails
    if ($login_input === '' || $password === '') {
        $error = "Invalid login credentials.";
    } elseif (mb_strlen($login_input) > 120 || mb_strlen($password) > 500) {
        $error = "Invalid login credentials.";
    } else {
        // Fetch only required fields, limit to 1
        $stmt = $pdo->prepare("
            SELECT id, role, full_name, password, needs_password_change
            FROM users
            WHERE email = ? OR full_name = ?
            LIMIT 1
        ");
        $stmt->execute([$login_input, $login_input]);
        $user = $stmt->fetch();

        // Constant-time behavior: if user not found, verify against dummy hash
        $dummyHash = '$2y$10$9nYHjTqzj0v1K9d7vKXrUe3pGQ2pG2sJw2sJw2sJw2sJw2sJw2sJw'; // valid bcrypt format
        $hashToCheck = $user['password'] ?? $dummyHash;

        $ok = password_verify($password, $hashToCheck);

        if ($user && $ok) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['role']    = (string)$user['role'];
            $_SESSION['name']    = (string)$user['full_name'];

            if ((int)$user['needs_password_change'] === 1) {
                header("Location: change_password.php");
                exit;
            }

            if ($user['role'] === 'resident') {
                header("Location: resident_dashboard.php");
            } elseif ($user['role'] === 'security') {
                header("Location: security_dashboard.php");
            } elseif ($user['role'] === 'admin') {
                header("Location: admin_dashboard.php");
            } else {
                // Unknown role -> safest fallback
                header("Location: index.php");
            }
            exit;
        }

        // Generic error (don’t leak whether user exists)
        $error = "Invalid login credentials.";
        usleep(200000); // tiny delay to reduce brute-force efficiency
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login — GateKeeper</title>
  <link rel="stylesheet" href="assets/css/styles.css" />
</head>
<body class="authbg">

  <header class="authbar">
    <div class="wrap authbar__inner">
      <a class="brand" href="index.php" aria-label="Back to landing">
        <span class="brand__mark"></span>
        <span class="brand__name">GateKeeper</span>
      </a>
      <a class="btn btn--ghost" href="index.php#contact">Contact Developers</a>
    </div>
  </header>

  <main class="auth">
    <div class="authcard reveal">
      <div class="authcard__media" aria-hidden="true">
        <div class="authcard__overlay"></div>
        <div class="authcard__mediaText">
          <h2>Secure access, clean records.</h2>
          <p>Verified roles, audit-ready logs, and a mobile-first guard workflow.</p>
          <div class="authcard__hint">Replace background in CSS: <strong>/assets/media/app-screenshot.png</strong></div>
        </div>
      </div>

      <div class="authcard__form">
        <div class="authhead">
          <h1>Welcome back</h1>
          <p class="muted">Sign in to continue.</p>
        </div>

        <?php if ($error): ?>
          <div class="alert alert--error" role="alert"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST" class="form" id="loginForm" novalidate>
          <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

          <div class="field">
            <label for="login_input">Email or Full Name</label>
            <input
              id="login_input"
              name="login_input"
              type="text"
              inputmode="email"
              autocomplete="username"
              placeholder="Enter your email or full name"
              required
              maxlength="120"
            />
            <div class="field__msg" data-field-msg="login_input"></div>
          </div>

          <div class="field">
            <label for="password">Password</label>
            <div class="passwrap">
              <input
                id="password"
                name="password"
                type="password"
                autocomplete="current-password"
                placeholder="Enter your password"
                required
              />
              <button class="passtoggle" type="button" aria-label="Show password" data-toggle-pass>👁️</button>
            </div>
            <div class="caps" id="capsWarn" hidden>Caps Lock is ON</div>
            <div class="field__msg" data-field-msg="password"></div>
          </div>

          <div class="row">
            <label class="check">
              <input type="checkbox" name="remember" />
              <span>Remember me</span>
            </label>
            <a class="link" href="https://wa.me/233593765402" target="_blank" rel="noopener">Forgot password?</a>
          </div>

          <button class="btn btn--primary btn--full" type="submit" data-submit>
            <span class="btn__text">Sign in</span>
            <span class="btn__spinner" aria-hidden="true"></span>
          </button>

          <div class="small muted">
            Don’t have an account? <a class="link" href="https://wa.me/233593765402" target="_blank" rel="noopener">Contact administrator</a>
          </div>
        </form>
      </div>
    </div>
  </main>

  <script src="assets/js/auth.js" defer></script>
  <script src="assets/js/main.js" defer></script>
</body>
</html>
