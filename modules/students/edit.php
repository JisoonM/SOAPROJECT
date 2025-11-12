<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../config/database.php';

if (!is_logged_in()) {
    header('Location: /SOA/index.php');
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare('SELECT * FROM students WHERE id = ?');
$stmt->execute([$id]);
$s = $stmt->fetch();
if (!$s) {
    echo '<div class="ui-container"><div class="ui-card"><p>Student not found.</p><a href="index.php" class="btn btn-ghost">Back</a></div></div>';
    require_once __DIR__ . '/../../includes/footer.php';
    exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $grade_level = trim($_POST['grade_level'] ?? '');
    $monthly_tuition = floatval($_POST['monthly_tuition'] ?? 0);

    if ($first_name === '' || $last_name === '') {
        $errors[] = 'First and last name are required.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('UPDATE students SET first_name=?, last_name=?, grade_level=?, monthly_tuition=? WHERE id=?');
        $stmt->execute([$first_name, $last_name, $grade_level, $monthly_tuition, $id]);
        header('Location: view.php?id=' . $id);
        exit;
    }
}
?>
<div class="ui-container">
  <div class="ui-card">
    <h3>Edit Student</h3>
    <?php if ($errors): ?>
      <ul style="color:red">
        <?php foreach ($errors as $e): ?>
          <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
    <form method="post">
      <div class="form-row">
        <div class="label">First name</div>
        <input class="input" type="text" name="first_name" value="<?= htmlspecialchars($s['first_name']) ?>">
      </div>
      <div class="form-row">
        <div class="label">Last name</div>
        <input class="input" type="text" name="last_name" value="<?= htmlspecialchars($s['last_name']) ?>">
      </div>
      <div class="form-row">
        <div class="label">Grade</div>
        <input class="input" type="text" name="grade_level" value="<?= htmlspecialchars($s['grade_level']) ?>">
        <div style="width:16px"></div>
        <div class="label">Tuition</div>
        <input class="input" type="number" name="monthly_tuition" value="<?= htmlspecialchars($s['monthly_tuition']) ?>">
      </div>
      <div style="margin-top:12px;display:flex;gap:8px;justify-content:flex-end">
        <a href="view.php?id=<?= $s['id'] ?>" class="btn btn-ghost">Cancel</a>
        <button class="btn btn-primary" type="submit">Save</button>
      </div>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php';
