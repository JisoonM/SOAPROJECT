<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../config/database.php';

if (!is_logged_in()) {
    header('Location: /SOA/index.php');
    exit;
}

 $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
 $stmt = $pdo->prepare('SELECT s.*, g.name as guardian_name, g.phone as guardian_phone, g.email as guardian_email FROM students s LEFT JOIN guardians g ON s.id = g.student_id AND g.is_primary = 1 WHERE s.id = ?');
 $stmt->execute([$id]);
 $s = $stmt->fetch();
if (!$s) {
    echo '<div class="ui-container"><div class="ui-card"><p>Student not found.</p><a href="index.php" class="btn btn-ghost">Back</a></div></div>';
    require_once __DIR__ . '/../../includes/footer.php';
    exit;
}
?>
<div class="ui-container">
  <div class="ui-card">
    <div style="display:flex;justify-content:space-between;align-items:center">
      <div>
        <h3 style="margin:0"><?= htmlspecialchars($s['last_name'] . ', ' . $s['first_name']) ?></h3>
        <p class="muted small" style="margin:4px 0 0 0">Grade: <?= htmlspecialchars($s['grade_level']) ?> • Status: <?= htmlspecialchars($s['status']) ?></p>
      </div>
      <div style="text-align:right">
        <button onclick="window.print()" class="btn btn-cta">Print</button>
      </div>
    </div>

    <div style="margin-top:12px; display:grid; grid-template-columns: 1fr 1fr; gap:12px;">
      <div>
        <p style="margin:4px 0;"><strong>Student Number:</strong> <?= htmlspecialchars($s['student_number']) ?></p>
        <p style="margin:4px 0;"><strong>Monthly Tuition:</strong> ₱<?= number_format($s['monthly_tuition'],2) ?></p>
      </div>
      <div>
        <p style="margin:4px 0;"><strong>Primary Guardian:</strong> <?= htmlspecialchars($s['guardian_name'] ?? '—') ?></p>
        <p style="margin:4px 0;"><strong>Phone:</strong> <?= htmlspecialchars($s['guardian_phone'] ?? '—') ?></p>
        <p style="margin:4px 0;"><strong>Email:</strong> <?= htmlspecialchars($s['guardian_email'] ?? '—') ?></p>
      </div>
    </div>

    <div style="margin-top:12px">
      <a href="edit.php?id=<?= $s['id'] ?>" class="btn btn-secondary">Edit</a>
      <a onclick="return confirm('Delete this student?')" href="delete.php?id=<?= $s['id'] ?>" class="btn btn-ghost">Delete</a>
      <a href="index.php" class="btn btn-ghost">Back</a>
    </div>
  </div>
</div>

<style>
@media print {
  header, .nav-actions, .btn, .btn-ghost, .btn-secondary { display: none !important; }
  body, html { background: white !important; color: #000 !important; }
  .ui-card { box-shadow: none !important; border: none !important; }
  .ui-container { padding: 0 !important; }
}
</style>

<?php require_once __DIR__ . '/../../includes/footer.php';
