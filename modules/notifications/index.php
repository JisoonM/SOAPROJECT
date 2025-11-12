<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../config/database.php';

if (!is_logged_in()) {
    header('Location: /SOA/index.php');
    exit;
}

// Fetch queued notifications
$stmt = $pdo->prepare('SELECT n.*, s.first_name, s.last_name, g.email, g.phone FROM notifications n LEFT JOIN students s ON n.student_id = s.id LEFT JOIN guardians g ON n.guardian_id = g.id WHERE n.status = ? ORDER BY n.created_at ASC');
$stmt->execute(['queued']);
$queued = $stmt->fetchAll();
?>
<h2>Notification Queue</h2>
<p>Queued reminders waiting to be sent.</p>
<?php if (empty($queued)): ?>
    <p class="muted">No queued notifications.</p>
<?php else: ?>
<form method="post" action="send.php">
    <input type="hidden" name="action" value="send_selected">
    <table class="ui-table">
        <thead>
            <tr><th></th><th>ID</th><th>Student</th><th>Guardian</th><th>Method</th><th>Message</th><th>Created</th></tr>
        </thead>
        <tbody>
        <?php foreach ($queued as $n): ?>
            <tr>
                <td><input type="checkbox" name="ids[]" value="<?= (int)$n['id'] ?>"></td>
                <td><?= (int)$n['id'] ?></td>
                <td><?= htmlspecialchars($n['last_name'] . ', ' . $n['first_name']) ?></td>
                <td><?= htmlspecialchars($n['email'] ?: $n['phone']) ?></td>
                <td><?= htmlspecialchars($n['method']) ?></td>
                <td class="small muted"><?= nl2br(htmlspecialchars($n['message'])) ?></td>
                <td class="small muted"><?= htmlspecialchars($n['created_at']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <div style="margin-top:12px">
        <button class="btn btn-primary" type="submit">Send Selected</button>
        <a class="btn btn-secondary" href="send.php?action=send_all">Send All</a>
    </div>
</form>
<?php endif; ?>

<p style="margin-top:18px"><a href="history.php" class="btn btn-ghost">View History</a></p>

<?php require_once __DIR__ . '/../../includes/footer.php';
