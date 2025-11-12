<?php
require_once __DIR__ . '/../config/database.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) {
    echo json_encode(['success' => false, 'message' => 'Invalid payload']);
    exit;
}

$student_number = trim($data['student_number'] ?? '');
$first_name = trim($data['first_name'] ?? '');
$last_name = trim($data['last_name'] ?? '');
$grade_level = trim($data['grade_level'] ?? '');
$monthly_tuition = floatval($data['monthly_tuition'] ?? 0);
$guardian_name = trim($data['guardian_name'] ?? '');
$guardian_phone = trim($data['guardian_phone'] ?? '');
$guardian_email = trim($data['guardian_email'] ?? '');

if ($first_name === '' || $last_name === '') {
    echo json_encode(['success' => false, 'message' => 'First and last name required']);
    exit;
}

try {
    $pdo->beginTransaction();

    // Get the monthly tuition for the selected grade
    $tuition_stmt = $pdo->prepare("SELECT monthly_tuition FROM grade_tuition WHERE grade_level = ? AND school_year = '2025-2026'");
    $tuition_stmt->execute([$grade_level]);
    $monthly_tuition = $tuition_stmt->fetchColumn() ?: 0;

    $stmt = $pdo->prepare('INSERT INTO students (student_number, first_name, last_name, grade_level, monthly_tuition, status, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())');
    $stmt->execute([$student_number, $first_name, $last_name, $grade_level, $monthly_tuition, 'active']);
    $student_id = $pdo->lastInsertId();

    if ($guardian_name !== '') {
        $stmt = $pdo->prepare('INSERT INTO guardians (student_id, name, relationship, phone, email, is_primary, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())');
        $stmt->execute([$student_id, $guardian_name, NULL, $guardian_phone, $guardian_email, 1]);
    }

    $pdo->commit();
    echo json_encode(['success' => true, 'id' => $student_id]);
} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
