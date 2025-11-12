<?php
// cron/daily_notification.php
// This script is intended to be run daily (via cron or Task Scheduler) to queue reminders.
// For MVP it finds SOA records for the current month with current_balance > 0 and creates a notification for the primary guardian.

require_once __DIR__ . '/../config/database.php';
$config = require __DIR__ . '/../config/notifications.php';

$month = (int)date('n');
$year = (int)date('Y');
$reminder_days = $config['reminder_days_before_due'] ?? 7;

// Find soa_records for current month with positive balance
$stmt = $pdo->prepare('SELECT sr.*, s.first_name, s.last_name FROM soa_records sr JOIN students s ON sr.student_id = s.id WHERE sr.period_month = ? AND sr.period_year = ? AND sr.current_balance > 0');
$stmt->execute([$month, $year]);
$rows = $stmt->fetchAll();

foreach ($rows as $r) {
    $student_id = $r['student_id'];
    // find primary guardian
    $gstmt = $pdo->prepare('SELECT * FROM guardians WHERE student_id = ? AND is_primary = 1 LIMIT 1');
    $gstmt->execute([$student_id]);
    $guardian = $gstmt->fetch();
    if (!$guardian) continue; // no guardian to notify

    // avoid duplicate for same student/period/method queued
    $check = $pdo->prepare('SELECT COUNT(*) FROM notifications WHERE student_id = ? AND method = ? AND message LIKE ? AND status = "queued"');
    $like = "%Period: {$r['period_month']}/{$r['period_year']}%";
    $check->execute([$student_id, 'email', $like]);
    $count = $check->fetchColumn();
    if ($count > 0) continue; // already queued

    $message = "Dear {$guardian['name']},\n\nThis is a reminder that an outstanding balance remains on the account of {$r['first_name']} {$r['last_name']}.\n\nDetails:\nPrevious balance: {$r['previous_balance']}\nTuition charge: {$r['tuition_charge']}\nPayments made: {$r['payments_made']}\nCurrent balance: {$r['current_balance']}\n\nPlease settle the amount by the due date. Period: {$r['period_month']}/{$r['period_year']}\n\nThank you.\n";

    $ins = $pdo->prepare('INSERT INTO notifications (student_id, guardian_id, method, message, status, created_at) VALUES (?, ?, ?, ?, ?, NOW())');
    $ins->execute([$student_id, $guardian['id'], 'email', $message, 'queued']);
}

// Simple output when run from CLI
if (php_sapi_name() === 'cli') {
    echo "Queued notifications for " . count($rows) . " SOA records.\n";
}
