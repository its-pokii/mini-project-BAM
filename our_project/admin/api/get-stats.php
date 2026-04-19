<?php
require_once __DIR__ . '/../../auth/config.php';
header('Content-Type: application/json');

function getCount($connector, $sql)
{
    $result = mysqli_query($connector, $sql);
    if (!$result) {
        return null;
    }

    $row = mysqli_fetch_assoc($result);
    return isset($row['total']) ? (int)$row['total'] : null;
}

$total_users = getCount($connector, "SELECT COUNT(*) AS total FROM users");
$alumni_pending = getCount($connector, "SELECT COUNT(*) AS total FROM users WHERE role='alumni' AND status='pending'");
$stories_pending = getCount($connector, "SELECT COUNT(*) AS total FROM success_stories WHERE status='pending'");
$active_users = getCount($connector, "SELECT COUNT(*) AS total FROM users WHERE status='active'");

if (
    $total_users === null ||
    $alumni_pending === null ||
    $stories_pending === null ||
    $active_users === null
) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to load dashboard statistics']);
    exit;
}

$stats = [
    'total_users' => (int)$total_users,
    'alumni_pending' => (int)$alumni_pending,
    'stories_pending' => (int)$stories_pending,
    'active_users' => (int)$active_users
];

echo json_encode($stats);