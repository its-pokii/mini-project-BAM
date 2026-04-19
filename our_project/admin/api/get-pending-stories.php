<?php
require_once __DIR__ . '/../../auth/config.php';
header('Content-Type: application/json');

// We join with the users table so we can show the Author's Name 
// instead of a boring ID number.
$sql = "SELECT 
            s.id, 
            s.title, 
            s.created_at, 
            u.name AS author_name 
        FROM success_stories s
        JOIN users u ON s.user_id = u.id 
        WHERE s.status = 'pending' 
        ORDER BY s.created_at DESC 
        LIMIT 5";

$result = mysqli_query($connector, $sql);

$stories = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $stories[] = $row;
    }
} else {
    // If the table doesn't exist yet, this prevents a total crash
    echo json_encode([]);
    exit;
}

echo json_encode($stories);
exit;