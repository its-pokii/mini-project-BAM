<?php
require_once __DIR__ . '/../../auth/config.php';
header('Content-Type: application/json');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($id <= 0) {
    echo json_encode(['success' => false, 'error' => 'Invalid ID']);
    exit;
}

// Check your DB ENUM: is it 'accepted' or 'approved'?
$status = ($action === 'approve') ? 'accepted' : 'rejected';

$sql = "UPDATE success_stories SET status = '$status' WHERE id = $id";

if (mysqli_query($connector, $sql)) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => mysqli_error($connector)]);
}