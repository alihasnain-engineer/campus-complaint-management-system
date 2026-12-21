<?php
require_once __DIR__ . '/includes/bootstrap.php';

// MODULE 2: Student complaints
$user = require_role('student');
$errors = [];
$form = ['title' => '', 'category' => '', 'location' => '', 'description' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    foreach ($form as $key => $value) {
        $form[$key] = post_text($key);
    }

    if ($form['title'] === '') $errors[] = 'Complaint title is required.';
    if (!in_array($form['category'], CATEGORIES, true)) $errors[] = 'Please select a valid category.';
    if ($form['location'] === '') $errors[] = 'Location or room number is required.';
    if ($form['description'] === '') $errors[] = 'Description is required.';
    foreach (LIMITS as $field => $max) {
        if (text_length($form[$field]) > $max) $errors[] = "The $field can have at most $max characters.";
    }

    if (!$errors) {
        // The owner ID comes from the session, not from the HTML form.
        $stmt = db()->prepare('INSERT INTO complaints (student_id, title, category, location, description) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$user['id'], $form['title'], $form['category'], $form['location'], $form['description']]);
        flash('Complaint submitted successfully. Its status is Pending.');
        redirect('student.php'); // prevents a duplicate submission on page refresh
    }
    http_response_code(400);
}

$stmt = db()->prepare('SELECT * FROM complaints WHERE student_id = ? ORDER BY id DESC');
$stmt->execute([$user['id']]);
$complaints = $stmt->fetchAll();
$message = take_message();
$pageTitle = 'Student Dashboard';
require __DIR__ . '/includes/header.php';
?>
  <main class="dashboard">
    <div class="page-heading">
      <div><h1>Student Dashboard</h1><p class="muted">Report a campus problem and follow its progress.</p></div>
      <a class="text-link" href="#my-complaints">My complaints ↓</a>
    </div>
    <?php if ($message): ?><div class="alert success" role="status"><?= e($message) ?></div><?php endif; ?>
    <?php if ($errors): ?>
      <div class="alert error" role="alert"><strong>Please check the form.</strong>
        <ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul>
      </div>
    <?php endif; ?>
    <div class="student-grid">
      <section class="panel">
        <div class="panel-heading"><h2>Submit a new complaint</h2><p class="muted">All fields are required.</p></div>
        <div class="panel-body">
          <form method="post" action="student.php" class="complaint-form">
            <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
            <label for="title">Complaint title</label>
            <input id="title" name="title" maxlength="<?= LIMITS['title'] ?>" value="<?= e($form['title']) ?>" placeholder="e.g. Projector not working" required>
            <label for="category">Category</label>
            <select id="category" name="category" required>
              <option value="">Select a category</option>
              <?php foreach (CATEGORIES as $category): ?>
                <option <?= $form['category'] === $category ? 'selected' : '' ?>><?= e($category) ?></option>
              <?php endforeach; ?>
            </select>
            <label for="location">Location or room number</label>
            <input id="location" name="location" maxlength="<?= LIMITS['location'] ?>" value="<?= e($form['location']) ?>" placeholder="e.g. Lab 3, Block B" required>
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="5" maxlength="<?= LIMITS['description'] ?>" placeholder="Describe the issue clearly so it can be resolved." required><?= e($form['description']) ?></textarea>
            <button type="submit" class="full-width">Submit complaint</button>
          </form>
        </div>
      </section>
      <section class="panel history-panel" id="my-complaints">
        <div class="panel-heading heading-row"><div><h2>My complaints</h2><p class="muted">Only complaints submitted by your account.</p></div><span class="count-label"><?= count($complaints) ?> total</span></div>
        <?php if (!$complaints): ?>
          <div class="empty-state"><strong>No complaints yet</strong><p class="muted">Your submitted complaints and their status will appear here.</p></div>
        <?php else: ?>
          <div class="complaint-list">
            <?php foreach ($complaints as $complaint): ?>
              <article class="complaint-item" data-complaint-id="<?= e($complaint['id']) ?>">
                <div class="complaint-top"><div class="complaint-id">Complaint #<?= e($complaint['id']) ?></div><span class="status <?= e(status_class($complaint['status'])) ?>"><?= e($complaint['status']) ?></span></div>
                <h3><?= e($complaint['title']) ?></h3>
                <div class="complaint-meta"><span><?= e($complaint['category']) ?></span><span><?= e($complaint['location']) ?></span></div>
                <p class="description"><?= e($complaint['description']) ?></p>
                <div class="date-text">Submitted: <?= e($complaint['created_at']) ?></div>
              </article>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </section>
    </div>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
