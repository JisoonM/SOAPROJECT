<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../config/database.php';

if (!is_logged_in()) {
    header('Location: /SOA/login.php');
    exit;
}

$payment_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$payment_id) {
    die("Payment ID is required");
}

try {
    // Get payment details with student and guardian info
    $stmt = $pdo->prepare("
        SELECT 
            p.*,
            CONCAT(s.first_name, ' ', s.last_name) as student_name,
            s.student_number,
            s.grade_level,
            g.name as guardian_name,
            g.phone as guardian_phone,
            g.email as guardian_email
        FROM payments p
        JOIN students s ON p.student_id = s.id
        LEFT JOIN guardians g ON p.guardian_id = g.id
        WHERE p.id = ?
    ");
    $stmt->execute([$payment_id]);
    $payment = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$payment) {
        die("Payment not found");
    }

} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}
?>

<div class="dashboard-container">
    <div style="max-width: 800px; margin: 0 auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h1>Payment Details</h1>
            <button onclick="window.print()" class="btn btn-cta">Print Receipt</button>
        </div>

        <div class="card-dark receipt-container" style="padding: 1.5rem; border-radius: 0.5rem;">
            <!-- School Header -->
            <div class="school-header" style="text-align: center; margin-bottom: 1.5rem;">
                <h2 style="margin: 0;">WELLSPRING OF GRACE SCHOOL INC.</h2>
                <p style="color: var(--muted); margin: 0.5rem 0;">San Pedro Laguna</p>
                <p style="color: var(--muted); font-size: 0.9rem;">Phone: (63)93812372 | Email: finance@wellspring.edu.ph</p>
                <h3 style="margin: 1rem 0; color: var(--muted);">PAYMENT RECEIPT</h3>
            </div>

            <!-- Payment Info -->
            <div style="margin-bottom: 1.5rem;">
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;">
                    <div>
                        <p><strong>Receipt Number:</strong><br><?= htmlspecialchars($payment['receipt_number']) ?></p>
                        <p><strong>Date:</strong><br><?= date('F j, Y', strtotime($payment['payment_date'])) ?></p>
                        <p><strong>Payment Method:</strong><br><?= htmlspecialchars(ucfirst($payment['method'])) ?></p>
                    </div>
                    <div>
                        <p><strong>Amount:</strong><br>₱<?= number_format($payment['amount'], 2) ?></p>
                        <p><strong>Status:</strong><br>
                            <span class="badge success">Recorded</span>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Student Info -->
            <div style="margin-bottom: 1.5rem; padding-top: 1rem; border-top: 1px solid var(--border-color);">
                <h3 style="margin: 0 0 1rem 0;">Student Information</h3>
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;">
                    <div>
                        <p><strong>Student Name:</strong><br><?= htmlspecialchars($payment['student_name']) ?></p>
                        <p><strong>Student Number:</strong><br><?= htmlspecialchars($payment['student_number']) ?></p>
                        <p><strong>Grade Level:</strong><br><?= htmlspecialchars($payment['grade_level']) ?></p>
                    </div>
                    <div>
                        <p><strong>Guardian Name:</strong><br><?= htmlspecialchars($payment['guardian_name']) ?></p>
                        <p><strong>Contact:</strong><br>
                            <?= htmlspecialchars($payment['guardian_phone']) ?><br>
                            <?= htmlspecialchars($payment['guardian_email']) ?>
                        </p>
                    </div>
                </div>
            </div>

            <!-- System Info -->
            <div style="margin-top: 2rem; padding-top: 1rem; border-top: 1px solid var(--border-color); color: var(--muted); font-size: 0.9rem;">
                <p style="margin: 0;">Payment recorded on: <?= date('F j, Y h:i A', strtotime($payment['created_at'])) ?></p>
                <p style="margin: 0;">Payment ID: <?= $payment['id'] ?></p>
            </div>
        </div>

        <!-- Actions -->
        <div style="display: flex; gap: 1rem; justify-content: flex-end; margin-top: 1.5rem;" class="actions">
            <a href="../soa/generate.php?student_id=<?= $payment['student_id'] ?>" class="btn btn-secondary">View SOA</a>
            <a href="index.php" class="btn-ghost">Back to Payments</a>
        </div>
    </div>
</div>

<style>
@media print {
    /* Hide navigation and action buttons */
    header, .nav-actions, .actions, .btn { 
        display: none !important; 
    }

    /* Page setup */
    @page {
        size: A4 portrait;
        margin: 1.5cm 2cm;
    }

    /* General formatting */
    body, html {
        background: white !important;
        font-size: 12pt;
        line-height: 1.3;
        color: #000 !important;
    }

    /* Container adjustments */
    .dashboard-container {
        padding: 0 !important;
    }

    /* Receipt container */
    .receipt-container {
        border: 1px solid #000 !important;
        background: white !important;
        box-shadow: none !important;
    }

    /* Text colors */
    h1, h2, h3, p, .muted {
        color: #000 !important;
    }

    /* Badge styling */
    .badge.success {
        border: 1px solid #000;
        background: none !important;
        color: #000 !important;
    }
}
</style>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>