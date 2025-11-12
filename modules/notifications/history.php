<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../config/database.php';

if (!is_logged_in()) {
    header('Location: /SOA/index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT n.*, s.first_name, s.last_name, g.name as guardian_name FROM notifications n LEFT JOIN students s ON n.student_id = s.id LEFT JOIN guardians g ON n.guardian_id = g.id ORDER BY n.created_at DESC LIMIT 200');
$stmt->execute();
$logs = $stmt->fetchAll();
?>
<h2>Notification History</h2>
<p>Recent notifications (last 200)</p>
<table class="ui-table">
    <thead>
        <tr><th>ID</th><th>Student</th><th>Guardian</th><th>Method</th><th>Status</th><th>Sent At</th><th>Message</th></tr>
    </thead>
    <tbody>
    <?php foreach ($logs as $l): ?>
        <tr>
            <td><?= (int)$l['id'] ?></td>
            <td><?= htmlspecialchars($l['last_name'] . ', ' . $l['first_name']) ?></td>
            <td><?= htmlspecialchars($l['guardian_name']) ?></td>
            <td><?= htmlspecialchars($l['method']) ?></td>
            <td><?= htmlspecialchars($l['status']) ?></td>
            <td class="small muted"><?= htmlspecialchars($l['sent_at']) ?></td>
            <td class="small muted"><?= nl2br(htmlspecialchars($l['message'])) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../../includes/footer.php';
