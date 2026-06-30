<?php
require_once 'config/database.php';
header('Content-Type: application/json');

$data = [
    'hostel_id' => $_POST['hostel_id'] ?? '',
    'student_name' => trim($_POST['student_name'] ?? ''),
    'rating' => $_POST['rating'] ?? '',
    'comment' => trim($_POST['comment'] ?? '')
];

if (empty($data['student_name']) || empty($data['rating']) || empty($data['comment'])) {
    echo json_encode(['success' => false, 'error' => 'Please fill all fields']);
    exit;
}

if (empty($data['hostel_id'])) {
    echo json_encode(['success' => false, 'error' => 'Invalid hostel']);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO reviews (hostel_id, student_name, rating, comment, is_approved) VALUES (?, ?, ?, ?, 0)");
    $stmt->execute([$data['hostel_id'], $data['student_name'], $data['rating'], $data['comment']]);
    
    echo json_encode(['success' => true]);
} catch(Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
}
?>