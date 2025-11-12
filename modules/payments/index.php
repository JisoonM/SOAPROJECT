<?php
require_once __DIR__ . '/../../includes/header.php';

if (!is_logged_in()) {
    header('Location: /SOA/login.php');
    exit;
}

require_once __DIR__ . '/../../config/database.php';

// Fetch recent payments
$stmt = $pdo->query("
    SELECT 
        p.id,
        p.amount,
        p.method,
        p.receipt_number,
        p.payment_date,
        CONCAT(s.first_name, ' ', s.last_name) as student_name,
        p.guardian_name
    FROM payments p
    JOIN students s ON p.student_id = s.id
    ORDER BY p.payment_date DESC
    LIMIT 10
");
$payments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="dashboard-container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1>Payment Records</h1>
        <div style="display: flex; gap: 1rem;">
            <a href="export.php" class="btn btn-secondary">Export to Excel</a>
            <a href="/SOA/modules/payments/add.php" class="btn btn-cta btn-start">Record Payment</a>
        </div>
    </div>

    <div class="card-dark" style="padding: 1.5rem; border-radius: 0.5rem;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr>
                    <th style="text-align: left; padding: 12px;">Date</th>
                    <th style="text-align: left; padding: 12px;">Student</th>
                    <th style="text-align: left; padding: 12px;">Amount</th>
                    <th style="text-align: left; padding: 12px;">Method</th>
                    <th style="text-align: left; padding: 12px;">Guardian</th>
                    <th style="text-align: left; padding: 12px;">Receipt #</th>
                    <th style="text-align: right; padding: 12px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($payments)): ?>
                <tr>
                    <td colspan="6" style="text-align: center; padding: 20px;">No payments recorded yet.</td>
                </tr>
                <?php else: ?>
                    <?php foreach ($payments as $payment): ?>
                    <tr style="border-top: 1px solid var(--border-color);">
                        <td style="padding: 12px;"><?= htmlspecialchars(date('M j, Y', strtotime($payment['payment_date']))) ?></td>
                        <td style="padding: 12px;"><?= htmlspecialchars($payment['student_name']) ?></td>
                        <td style="padding: 12px;">₱<?= number_format($payment['amount'], 2) ?></td>
                        <td style="padding: 12px;"><?= htmlspecialchars(ucfirst($payment['method'])) ?></td>
                        <td style="padding: 12px;"><?= htmlspecialchars($payment['guardian_name'] ?? '') ?></td>
                        <td style="padding: 12px;"><?= htmlspecialchars($payment['receipt_number']) ?></td>
                        <td style="padding: 12px; text-align: right;">
                            <a href="/SOA/modules/payments/view.php?id=<?= $payment['id'] ?>" class="btn-ghost small">View</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>