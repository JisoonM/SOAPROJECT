<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../config/database.php';

if (!is_logged_in()) {
    header('Location: /SOA/index.php');
    exit;
}

$students = [];
try {
    $stmt = $pdo->query('
        SELECT s.*, COALESCE(gt.monthly_tuition, s.monthly_tuition) as current_monthly_tuition 
        FROM students s 
        LEFT JOIN grade_tuition gt ON s.grade_level = gt.grade_level AND gt.school_year = "2025-2026"
        ORDER BY s.last_name, s.first_name
    ');
    $students = $stmt->fetchAll();
} catch (Exception $e) {
    $students = [];
}
?>
<div class="ui-container">
  <div style="display:flex;justify-content:space-between;align-items:center">
    <h2 style="margin:0">Students</h2>
    <a class="btn btn-primary" href="add.php">Add Student</a>
  </div>

  <div class="ui-card" style="margin-top:12px">
    <table class="ui-table">
      <thead>
        <tr><th>ID</th><th>Name</th><th>Grade</th><th>Monthly Tuition</th><th>Status</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php foreach ($students as $s): ?>
            <tr>
                <td><?= htmlspecialchars($s['id']) ?></td>
                <td><?= htmlspecialchars($s['last_name'] . ', ' . $s['first_name']) ?></td>
                <td><?= htmlspecialchars($s['grade_level']) ?></td>
                <td>₱<?= number_format($s['current_monthly_tuition'],2) ?></td>
                <td><span class="badge <?= $s['status']==='active' ? 'success' : '' ?>"><?= htmlspecialchars($s['status']) ?></span></td>
                <td>
                    <a class="btn btn-ghost" href="view.php?id=<?= urlencode($s['id']) ?>">View</a>
                    <a class="btn btn-secondary" href="edit.php?id=<?= urlencode($s['id']) ?>">Edit</a>
                    <a class="btn btn-ghost" onclick="return confirm('Are you sure you want to delete this student?')" href="delete.php?id=<?= urlencode($s['id']) ?>">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php';
