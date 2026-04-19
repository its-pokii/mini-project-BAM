<?php
// 1. Force errors to show up so we can see them in the Network tab
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 2. Correct path to your config
// If your file is in admin/api/approve-user.php, 
// you need to go up TWO levels (../../) to find auth/
require_once "../../auth/config.php"; 

header('Content-Type: application/json');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($id <= 0) {
    echo json_encode(['success' => false, 'error' => 'Invalid ID']);
    exit;
}

$status = ($action === 'approve') ? 'accepted' : 'rejected';

// Using your TABLE 1 structure
$sql = "UPDATE users SET status = '$status' WHERE id = $id";

if (mysqli_query($connector, $sql)) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => mysqli_error($connector)]);
}
exit;