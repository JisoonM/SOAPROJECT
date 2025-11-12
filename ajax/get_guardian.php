<?php
require_once __DIR__ . '/../config/database.php';
header('Content-Type: application/json');

$student_id = isset($_GET['student_id']) ? (int)$_GET['student_id'] : 0;
if (!$student_id) {
    echo json_encode(['success' => false]);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT id, name, phone, email FROM guardians WHERE student_id = ? AND is_primary = 1 LIMIT 1");
    $stmt->execute([$student_id]);
    $g = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($g) {
        echo json_encode(['success' => true, 'guardian' => $g]);
    } else {
        echo json_encode(['success' => true, 'guardian' => null]);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>