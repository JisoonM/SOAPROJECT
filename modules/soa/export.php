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

$student_id = $_GET['student_id'] ?? null;
$month = $_GET['month'] ?? date('n');
$year = $_GET['year'] ?? date('Y');

if (!$student_id) {
    die("Student ID is required");
}

try {
    // Get student details with guardian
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

    // Get payments
    $stmt = $pdo->prepare("
        SELECT * FROM payments
        WHERE student_id = ? 
        AND MONTH(payment_date) = ? 
        AND YEAR(payment_date) = ?
        ORDER BY payment_date DESC
    ");
    $stmt->execute([$student_id, $month, $year]);
    $payments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Format month name
    $month_name = date('F', mktime(0, 0, 0, $month, 1));

    // Prepare data for Excel
    $data = [
        // Header section
        ['Wellspring of Grace School Inc.'],
        ['Statement of Account'],
        ['For the Month of ' . $month_name . ' ' . $year],
        [''],
        
        // Student Information
        ['Student Information'],
        ['Name:', $student['full_name']],
        ['Student Number:', $student['student_number']],
        ['Grade Level:', $student['grade_level']],
        ['Guardian:', $student['guardian_name']],
        [''],
        
        // Financial Summary
        ['Statement Summary'],
        ['Previous Balance:', number_format($soa['previous_balance'], 2)],
        ['Monthly Tuition Fee:', number_format($soa['tuition_charge'], 2)],
        ['Total Payments Received:', number_format($soa['payments_made'], 2)],
        ['Current Balance:', number_format($soa['current_balance'], 2)],
        [''],
    ];

    // Add payment history if any
    if (!empty($payments)) {
        $data[] = ['Payment History'];
        $data[] = ['Date', 'Receipt #', 'Method', 'Amount'];
        foreach ($payments as $p) {
            $data[] = [
                date('M j, Y', strtotime($p['payment_date'])),
                $p['receipt_number'],
                ucfirst($p['method']),
                number_format($p['amount'], 2)
            ];
        }
    }

    // Additional footer info
    $data[] = [''];
    $data[] = ['Generated on:', date('F j, Y h:i A')];
    $data[] = ['Please present this Statement of Account when making payments.'];

    // Define headers (we'll use dummy headers since our data is pre-formatted)
    $headers = [''];

    // Generate filename
    $filename = 'SOA_' . str_replace(' ', '_', $student['last_name']) . '_' . $month_name . $year . '.xlsx';

    // Export to Excel
    exportToExcel($data, $headers, $filename);

} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}
?>