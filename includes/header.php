<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> | Campus Complaint System</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <header class="topbar">
    <div class="topbar-inner">
      <div class="brand"><img src="assets/logo.png" alt="COMSATS University Islamabad logo"><div><strong>Campus Complaint System</strong><span>COMSATS University · Sahiwal Campus</span></div></div>
      <form method="post" action="logout.php" class="account">
        <div class="account-info"><strong><?= e($user['name']) ?></strong><span><?= $user['role'] === 'admin' ? 'Administrator' : 'Student' ?></span></div>
        <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
        <button type="submit" class="secondary">Log out</button>
      </form>
    </div>
  </header>
