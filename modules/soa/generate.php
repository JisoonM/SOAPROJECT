<?php
require_once __DIR__ . '/../../includes/header.php';

if (!is_logged_in()) {
    header('Location: /SOA/login.php');
    exit;
}

require_once __DIR__ . '/../../config/database.php';

// Get parameters
$student_id = $_GET['student_id'] ?? null;
$month = $_GET['month'] ?? date('n');
$year = $_GET['year'] ?? date('Y');

if (!$student_id) {
    die("Student ID is required");
}

try {
    // Get student details
    $stmt = $pdo->prepare("
        SELECT 
            s.*,
            CONCAT(s.first_name, ' ', COALESCE(s.middle_name, ''), ' ', s.last_name) as full_name,
            g.name as guardian_name,
            g.phone as guardian_phone,
            g.email as guardian_email
        FROM students s
        LEFT JOIN guardians g ON s.id = g.student_id AND g.is_primary = 1
        WHERE s.id = ?
    ");
    $stmt->execute([$student_id]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);

    // Get SOA record
    $stmt = $pdo->prepare("
        SELECT * FROM soa_records
        WHERE student_id = ? AND period_month = ? AND period_year = ?
    ");
    $stmt->execute([$student_id, $month, $year]);
    $soa = $stmt->fetch(PDO::FETCH_ASSOC);

    // Get recent payments
    $stmt = $pdo->prepare("
        SELECT * FROM payments
        WHERE student_id = ? 
        AND MONTH(payment_date) = ? 
        AND YEAR(payment_date) = ?
        ORDER BY payment_date DESC
    ");
    $stmt->execute([$student_id, $month, $year]);
    $payments = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}

// Format month name
$month_name = date('F', mktime(0, 0, 0, $month, 1));
?>

<div class="dashboard-container">
    <div style="max-width: 800px; margin: 0 auto;">
        <!-- SOA Header -->
        <div class="school-header">
            <h1 style="margin-bottom: 0.5rem;">WELLSPRING OF GRACE SCHOOL INC.</h1>
            <h2 style="font-size: 1.2rem; color: var(--muted); margin: 0;">STATEMENT OF ACCOUNT</h2>
            <p style="color: var(--muted);">For the Month of <?= $month_name ?> <?= $year ?></p>
            <p style="font-size: 0.8rem; color: var(--muted);">San Pedro Laguna</p>
            <p style="font-size: 0.8rem; color: var(--muted);">Phone: (63)93812372 | Email: finance@wellspring.edu.ph</p>
        </div>

        <!-- Student Information -->
        <div class="card-dark" style="padding: 1.5rem; margin-bottom: 1.5rem; border-radius: 0.5rem;">
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;">
                <div>
                    <h3 style="font-size: 0.875rem; color: var(--muted); margin: 0;">Student Name</h3>
                    <p style="margin: 0.25rem 0;"><?= htmlspecialchars($student['full_name']) ?></p>
                </div>
                <div>
                    <h3 style="font-size: 0.875rem; color: var(--muted); margin: 0;">Student Number</h3>
                    <p style="margin: 0.25rem 0;"><?= htmlspecialchars($student['student_number']) ?></p>
                </div>
                <div>
                    <h3 style="font-size: 0.875rem; color: var(--muted); margin: 0;">Grade Level</h3>
                    <p style="margin: 0.25rem 0;"><?= htmlspecialchars($student['grade_level']) ?></p>
                </div>
                <div>
                    <h3 style="font-size: 0.875rem; color: var(--muted); margin: 0;">Guardian</h3>
                    <p style="margin: 0.25rem 0;"><?= htmlspecialchars($student['guardian_name']) ?></p>
                </div>
            </div>
        </div>

        <!-- Financial Summary -->
        <div class="card-dark financial-summary" style="padding: 1.5rem; margin-bottom: 1.5rem; border-radius: 0.5rem;">
            <h3 style="margin: 0 0 1rem 0;">Statement Summary</h3>
            
            <?php
            // Get annual tuition for the student's grade
            $stmt = $pdo->prepare("SELECT annual_tuition, monthly_tuition FROM grade_tuition WHERE grade_level = ? AND school_year = '2025-2026'");
            $stmt->execute([$student['grade_level']]);
            $tuition = $stmt->fetch();
            
            // Calculate annual payments and balance
            $stmt = $pdo->prepare("
                SELECT COALESCE(SUM(amount), 0) as total_paid 
                FROM payments 
                WHERE student_id = ? AND YEAR(payment_date) = ?
            ");
            $stmt->execute([$student_id, $year]);
            $annual_payments = $stmt->fetchColumn();
            
            $annual_balance = $tuition['annual_tuition'] - $annual_payments;
            ?>

            <div style="margin-bottom: 1rem;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                    <div class="muted small">Annual Tuition (SY 2025-2026)</div>
                    <div>₱<?= number_format($tuition['annual_tuition'], 2) ?></div>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                    <div class="muted small">Total Payments This Year</div>
                    <div style="color: #10b981;">-₱<?= number_format($annual_payments, 2) ?></div>
                </div>
                <div style="display: flex; justify-content: space-between; padding-top: 0.5rem; margin-bottom: 1rem; border-top: 1px dashed var(--border-color);">
                    <div style="font-weight: 600;">Remaining Annual Balance</div>
                    <div style="font-weight: 600;">₱<?= number_format($annual_balance, 2) ?></div>
                </div>
            </div>

            <table style="width: 100%;" class="financial-table">
                <tr>
                    <td style="padding: 0.5rem 0; width: 70%">Previous Balance as of <?= date('F j, Y', strtotime($month_name . ' 1, ' . $year . ' -1 month')) ?>:</td>
                    <td style="text-align: right;">₱<?= number_format($soa['previous_balance'], 2) ?></td>
                </tr>
                <tr>
                    <td style="padding: 0.5rem 0;">Monthly Tuition Fee:</td>
                    <td style="text-align: right;">₱<?= number_format($soa['tuition_charge'], 2) ?></td>
                </tr>
                <tr>
                    <td style="padding: 0.5rem 0;">Total Payments Received:</td>
                    <td style="text-align: right; color: #10b981;">-₱<?= number_format($soa['payments_made'], 2) ?></td>
                </tr>
                <tr style="font-weight: bold;">
                    <td style="padding: 0.5rem 0; border-top: 2px solid var(--border-color);">Current Month Balance as of <?= date('F j, Y') ?>:</td>
                    <td style="text-align: right; border-top: 2px solid var(--border-color);">₱<?= number_format($soa['current_balance'], 2) ?></td>
                </tr>
            </table>
        </div>

        <!-- Payment History -->
        <?php if (!empty($payments)): ?>
        <div class="card-dark" style="padding: 1.5rem; margin-bottom: 1.5rem; border-radius: 0.5rem;">
            <h3 style="margin-top: 0;">Payment History</h3>
            <table style="width: 100%;">
                <thead>
                    <tr>
                        <th style="text-align: left; padding: 0.5rem 0;">Date</th>
                        <th style="text-align: left; padding: 0.5rem 0;">Receipt #</th>
                        <th style="text-align: left; padding: 0.5rem 0;">Method</th>
                        <th style="text-align: right; padding: 0.5rem 0;">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($payments as $payment): ?>
                    <tr>
                        <td style="padding: 0.5rem 0;"><?= date('M j, Y', strtotime($payment['payment_date'])) ?></td>
                        <td><?= htmlspecialchars($payment['receipt_number']) ?></td>
                        <td><?= htmlspecialchars(ucfirst($payment['method'])) ?></td>
                        <td style="text-align: right;">₱<?= number_format($payment['amount'], 2) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>

        <!-- Actions -->
        <div style="display: flex; gap: 1rem; justify-content: flex-end;" class="actions">
            <button onclick="window.print()" class="btn btn-cta btn-start">Print SOA</button>
            <a href="export.php?student_id=<?= $student_id ?>&month=<?= $month ?>&year=<?= $year ?>" class="btn btn-secondary">Export Excel</a>
            <a href="/SOA/modules/payments/add.php?student_id=<?= $student_id ?>" class="btn-ghost">Record Payment</a>
        </div>

        <!-- Footer - Only visible in print -->
        <div class="soa-footer">
            <p style="margin-bottom: 15pt;">Please present this Statement of Account when making payments.</p>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-top: 30pt;">
                <div>
                    <div style="border-top: 1px solid #000; margin-top: 40pt; padding-top: 5pt;">
                        Parent/Guardian Signature
                    </div>
                </div>
                <div>
                    <div style="border-top: 1px solid #000; margin-top: 40pt; padding-top: 5pt;">
                        School Authorized Signature
                    </div>
                </div>
            </div>
            <p style="margin-top: 30pt; font-size: 8pt;">This is a computer-generated document. No signature required.</p>
            <p style="font-size: 8pt;">Generated on: <?= date('F j, Y h:i A') ?></p>
        </div>
    </div>
</div>

<style>
@media print {
    /* Hide navigation elements */
    header, .nav-actions, .actions, button, .btn, .btn-ghost { 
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
        max-width: none !important;
        width: 100% !important;
    }

    /* Cards formatting */
    .card-dark {
        box-shadow: none !important;
        border: 1px solid #ccc !important;
        break-inside: avoid;
        margin: 15pt 0 !important;
        padding: 15pt !important;
        background: white !important;
    }

    /* Typography */
    h1 {
        font-size: 18pt !important;
        margin-bottom: 5pt !important;
        color: #000 !important;
    }

    h2 {
        font-size: 14pt !important;
        margin: 5pt 0 !important;
        color: #333 !important;
    }

    h3 {
        font-size: 12pt !important;
        margin: 5pt 0 !important;
        color: #333 !important;
    }

    p {
        margin: 5pt 0 !important;
        color: #000 !important;
    }

    /* Table formatting */
    table {
        width: 100% !important;
        border-collapse: collapse !important;
    }

    th {
        font-weight: bold !important;
        text-align: left !important;
        border-bottom: 1pt solid #000 !important;
        padding: 5pt !important;
    }

    td {
        padding: 5pt !important;
        border-bottom: 0.5pt solid #ccc !important;
    }

    /* Header section */
    .soa-header {
        text-align: center;
        margin-bottom: 20pt !important;
    }

    /* Financial summary emphasis */
    .financial-summary tr:last-child {
        font-weight: bold !important;
        border-top: 1pt solid #000 !important;
    }

    /* School logo/header */
    .school-header {
        text-align: center;
        margin-bottom: 20pt !important;
        border-bottom: 2pt solid #000 !important;
        padding-bottom: 10pt !important;
    }

    /* Footer */
    .soa-footer {
        margin-top: 30pt !important;
        padding-top: 10pt !important;
        border-top: 1pt solid #000 !important;
        text-align: center;
        font-size: 9pt !important;
        color: #666 !important;
    }

    /* Avoid breaking inside elements */
    tr, td, th, .card-dark, .student-info, .financial-summary {
        break-inside: avoid !important;
    }

    /* Remove background colors and use border instead */
    .card-dark, .dashboard-container {
        background: none !important;
    }

    /* Hide specific elements */
    .btn-cta, .btn-start, .btn-ghost {
        display: none !important;
    }

    /* Force background and text colors */
    * {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        color-adjust: exact !important;
    }
}
</style>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>