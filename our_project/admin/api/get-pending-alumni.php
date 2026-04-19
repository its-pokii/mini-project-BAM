<?php
require_once __DIR__ . '/../../auth/config.php';
header('Content-Type: application/json');

/**
 * We JOIN 'users' with 'alumni_profiles' 
 * u.first_name + u.last_name = name
 * a.major & a.graduation_year come from the profiles table
 */
$sql = "SELECT 
            u.id, 
            CONCAT(u.first_name, ' ', u.last_name) AS name, 
            u.email, 
            u.created_at,
            a.major, 
            a.graduation_year
        FROM users u
        JOIN alumni_profiles a ON u.id = a.user_id
        WHERE u.role = 'alumni' AND u.status = 'pending'
        ORDER BY u.created_at DESC
        LIMIT 3";

$result = mysqli_query($connector, $sql);

$alumni = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $alumni[] = $row;
    }
} else {
    // If there's an error, send the specific MySQL error to help you debug
    http_response_code(500);
    echo json_encode(['error' => mysqli_error($connector)]);
    exit;
}

echo json_encode($alumni);
exit;