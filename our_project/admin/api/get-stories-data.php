<?php
require_once __DIR__ . '/../../auth/config.php';

// Updated to use 'author_id' as the link to 'users.id'
$query = "SELECT s.*, CONCAT(u.first_name, ' ', u.last_name) as author_name 
          FROM success_stories s 
          JOIN users u ON s.author_id = u.id 
          WHERE s.status = 'pending' 
          ORDER BY s.created_at DESC";

$storiesResult = mysqli_query($connector, $query);

if (!$storiesResult) {
    // This will tell you if any OTHER column names (like created_at) are wrong
    die("Database Error: " . mysqli_error($connector));
}

$totalPending = mysqli_num_rows($storiesResult);