<?php
require_once __DIR__ . '/includes/bootstrap.php';

// MODULE 1: Authentication
if (isset($_SESSION['user'])) {
    redirect(dashboard_for($_SESSION['user']['role']));
}

$error = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $email = strtolower(post_text('email'));
    $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';

    $stmt = db()->prepare('SELECT id, name, email, password, role FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $account = $stmt->fetch();

    if ($account && password_verify($password, $account['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => $account['id'], 'name' => $account['name'], 'role' => $account['role']];
        unset($_SESSION['csrf']);
        redirect(dashboard_for($account['role']));
    }
    http_response_code(401);
    $error = 'Invalid email or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sign in | Campus Complaint System</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body class="login-page">
  <main class="login-layout">
    <section class="login-intro">
      <div class="university">
        <img src="assets/logo.png" alt="COMSATS University Islamabad logo">
        <div><strong>COMSATS University Islamabad</strong><span>Sahiwal Campus</span></div>
      </div>
      <h1>Campus Complaint &amp;<br> Maintenance System</h1>
      <p>Report a campus facility issue and keep track of its resolution in one place.</p>
      <div class="login-features">
        <div><span class="feature-dot"></span> Submit facility complaints</div>
        <div><span class="feature-dot"></span> Track complaint status</div>
        <div><span class="feature-dot"></span> Manage and review complaints</div>
      </div>
      <p class="login-course">Software Project Management · CSE-494</p>
    </section>
    <section class="login-form-panel">
      <div class="login-form-content">
        <h2>Sign in</h2>
        <p class="muted">Use your student or administrator account.</p>
        <?php if ($error): ?><div class="alert error" role="alert"><?= e($error) ?></div><?php endif; ?>
        <form method="post" action="index.php">
          <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
          <label for="email">Email address</label>
          <input id="email" name="email" type="email" value="<?= e($email) ?>" placeholder="you@campus.test" autocomplete="username" required>
          <label for="password">Password</label>
          <input id="password" name="password" type="password" placeholder="Enter your password" autocomplete="current-password" required>
          <button type="submit" class="full-width">Sign in</button>
        </form>
        <div class="login-note">Local academic demonstration only.</div>
      </div>
    </section>
  </main>
  <script src="assets/script.js"></script>
</body>
</html>
