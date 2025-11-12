<?php
session_start();
// Helper function from header.php
function is_logged_in() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

// Prevent any output before headers
ob_start();
require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/excel_helper.php';

if (!is_logged_in()) {
    header('Location: /SOA/login.php');
    exit;
}

// Get all payments with student and guardian info
$stmt = $pdo->query("
    SELECT 
        p.payment_date,
        CONCAT(s.last_name, ', ', s.first_name) as student_name,
        p.amount,
        p.method,
        p.guardian_name,
        p.receipt_number,
        p.created_at
    FROM payments p
    JOIN students s ON p.student_id = s.id
    ORDER BY p.payment_date DESC
");
$payments = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Format data for Excel
$data = [];
foreach ($payments as $p) {
    $data[] = [
        date('M j, Y', strtotime($p['payment_date'])),
        $p['student_name'],
        number_format($p['amount'], 2),
        ucfirst($p['method']),
        $p['guardian_name'] ?? 'N/A',
        $p['receipt_number'],
        date('M j, Y g:i A', strtotime($p['created_at']))
    ];
}

// Define headers
$headers = ['Payment Date', 'Student', 'Amount', 'Method', 'Guardian', 'Receipt #', 'Recorded On'];

// Generate Excel file
exportToExcel($data, $headers, 'payments_' . date('Y-m-d') . '.xlsx');
?>