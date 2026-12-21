<?php
require_once __DIR__ . '/includes/bootstrap.php';

// MODULE 3: Administrator complaint management and summary.
$user = require_role('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $id = filter_var(post_text('complaint_id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $status = post_text('status');

    if ($id === false || !in_array($status, STATUSES, true)) {
        http_response_code(400);
        exit('Invalid complaint or status.');
    }

    $stmt = db()->prepare('SELECT id FROM complaints WHERE id = ?');
    $stmt->execute([$id]);
    if (!$stmt->fetch()) {
        http_response_code(404);
        exit('Complaint not found.');
    }

    $stmt = db()->prepare('UPDATE complaints SET status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?');
    $stmt->execute([$status, $id]);
    flash("Complaint #$id updated to $status.");
    redirect('admin.php');
}

$complaints = db()->query(
    'SELECT complaints.*, users.name AS student_name, users.email AS student_email
     FROM complaints JOIN users ON users.id = complaints.student_id ORDER BY complaints.id DESC'
)->fetchAll();

// Count actual database rows, including zero-count groups.
$total = (int)db()->query('SELECT COUNT(*) FROM complaints')->fetchColumn();
$byStatus = array_fill_keys(STATUSES, 0);
foreach (db()->query('SELECT status, COUNT(*) AS total FROM complaints GROUP BY status') as $row) {
    $byStatus[$row['status']] = (int)$row['total'];
}
$byCategory = array_fill_keys(CATEGORIES, 0);
foreach (db()->query('SELECT category, COUNT(*) AS total FROM complaints GROUP BY category') as $row) {
    $byCategory[$row['category']] = (int)$row['total'];
}

$message = take_message();
$pageTitle = 'Administrator Dashboard';
require __DIR__ . '/includes/header.php';
?>
  <main class="dashboard">
    <div class="page-heading">
      <div><h1>Administrator Dashboard</h1><p class="muted">Review facility complaints and update their status.</p></div>
      <a class="text-link" href="#category-summary">Category summary ↓</a>
    </div>
    <?php if ($message): ?><div class="alert success" role="status"><?= e($message) ?></div><?php endif; ?>
    <section aria-label="Complaint Summary">
      <div class="summary">
        <div class="metric"><span>Total</span><b><?= $total ?></b><small>All complaints</small></div>
        <div class="metric pending-edge"><span>Pending</span><b><?= $byStatus['Pending'] ?></b><small>Awaiting action</small></div>
        <div class="metric progress-edge"><span>In Progress</span><b><?= $byStatus['In Progress'] ?></b><small>Being addressed</small></div>
        <div class="metric resolved-edge"><span>Resolved</span><b><?= $byStatus['Resolved'] ?></b><small>Completed</small></div>
      </div>
    </section>
    <section class="panel admin-panel">
      <div class="panel-heading heading-row"><div><h2>All complaints</h2><p class="muted">Open details to review an issue, then select and update its status.</p></div><span class="count-label"><?= $total ?> records</span></div>
      <?php if (!$complaints): ?>
        <div class="empty-state"><strong>No complaints yet</strong><p class="muted">Student complaints will appear here when submitted.</p></div>
      <?php else: ?>
        <div class="table-wrap" tabindex="0" aria-label="Complaint records">
          <table class="admin-table">
            <thead><tr><th scope="col">ID</th><th scope="col">Complaint / location</th><th scope="col">Student</th><th scope="col">Category</th><th scope="col">Status</th><th scope="col">Update status</th></tr></thead>
            <tbody>
              <?php foreach ($complaints as $complaint): ?>
                <tr data-complaint-id="<?= e($complaint['id']) ?>">
                  <td class="id-cell">#<?= e($complaint['id']) ?></td>
                  <td class="subject-cell">
                    <strong><?= e($complaint['title']) ?></strong><div class="muted"><?= e($complaint['location']) ?></div>
                    <details>
                      <summary>View details</summary>
                      <div class="description"><?= e($complaint['description']) ?></div>
                      <div class="date-text">Email: <?= e($complaint['student_email']) ?><br>Submitted: <?= e($complaint['created_at']) ?><br>Last updated: <?= e($complaint['updated_at']) ?></div>
                    </details>
                  </td>
                  <td><?= e($complaint['student_name']) ?></td>
                  <td><?= e($complaint['category']) ?></td>
                  <td><span class="status <?= e(status_class($complaint['status'])) ?>"><?= e($complaint['status']) ?></span></td>
                  <td>
                    <form method="post" action="admin.php" class="inline-form">
                      <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                      <input type="hidden" name="complaint_id" value="<?= e($complaint['id']) ?>">
                      <select name="status" aria-label="New status for complaint <?= e($complaint['id']) ?>">
                        <?php foreach (STATUSES as $status): ?>
                          <option <?= $complaint['status'] === $status ? 'selected' : '' ?>><?= e($status) ?></option>
                        <?php endforeach; ?>
                      </select>
                      <button type="submit">Update</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </section>
    <section class="panel category-panel" id="category-summary">
      <div class="panel-heading"><h2>Complaints by category</h2><p class="muted">Counts from the MySQL/MariaDB database.</p></div>
      <div class="panel-body">
        <table class="category-table">
          <thead><tr><th scope="col">Facility category</th><th scope="col">Complaints</th></tr></thead>
          <tbody>
            <?php foreach ($byCategory as $category => $count): ?>
              <tr><td><?= e($category) ?></td><td><?= $count ?></td></tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>
  </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
