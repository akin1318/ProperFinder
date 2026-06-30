<?php
require_once 'config/database.php';
header('Content-Type: application/json');

$data = [
    'hostel_id' => $_POST['hostel_id'] ?? '',
    'student_name' => trim($_POST['student_name'] ?? ''),
    'contact' => trim($_POST['contact'] ?? ''),
    'room_type_requested' => $_POST['room_type_requested'] ?? '',
    'visit_date' => $_POST['visit_date'] ?? ''
];

// CONVERT DATE FROM DD/MM/YYYY TO YYYY-MM-DD (ADD THIS BLOCK)
if(!empty($data['visit_date'])) {
    $date_parts = explode('/', $data['visit_date']);
    if(count($date_parts) == 3) {
        $data['visit_date'] = $date_parts[2] . '-' . $date_parts[1] . '-' . $date_parts[0];
    }
}
// END OF DATE CONVERSION

// Validation
if (empty($data['student_name']) || empty($data['contact']) || empty($data['visit_date'])) {
    echo json_encode(['success' => false, 'error' => 'Please fill all required fields']);
    exit;
}

if (empty($data['hostel_id'])) {
    echo json_encode(['success' => false, 'error' => 'Invalid hostel']);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO requests (hostel_id, student_name, contact, room_type_requested, visit_date, status) VALUES (?, ?, ?, ?, ?, 'pending')");
    $stmt->execute([$data['hostel_id'], $data['student_name'], $data['contact'], $data['room_type_requested'], $data['visit_date']]);
    
    echo json_encode(['success' => true]);
} catch(Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
}
?>