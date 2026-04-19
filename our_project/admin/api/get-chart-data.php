<?php
require_once __DIR__ . '/../../auth/config.php';

// 1. REAL USER BREAKDOWN (Donut Chart)
$userQuery = "SELECT role, COUNT(*) as count FROM users GROUP BY role";
$userRes = mysqli_query($connector, $userQuery);
$userData = ['student' => 0, 'alumni' => 0];
while($row = mysqli_fetch_assoc($userRes)) {
    if(isset($userData[$row['role']])) $userData[$row['role']] = $row['count'];
}

// 2. REAL TREND DATA (Line Chart - Monthly Joins)
// This query counts how many users joined in each of the last 6 months
$trendQuery = "SELECT 
                    MONTHNAME(created_at) as month, 
                    COUNT(*) as count 
               FROM users 
               WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
               GROUP BY month, MONTH(created_at)
               ORDER BY MONTH(created_at) ASC";
$trendRes = mysqli_query($connector, $trendQuery);

$trendLabels = [];
$trendData = [];
while($row = mysqli_fetch_assoc($trendRes)) {
    $trendLabels[] = $row['month'];
    $trendData[] = $row['count'];
}

// 3. REAL TOP ALUMNI (Bar Chart - Based on Profile Completion or Likes)
// If you don't have a 'likes' table yet, we can rank them by who has a Bio
$alumniRankQuery = "SELECT u.first_name, LENGTH(a.bio) as score 
                    FROM users u 
                    JOIN alumni_profiles a ON u.id = a.user_id 
                    ORDER BY score DESC LIMIT 5";
$alumniRes = mysqli_query($connector, $alumniRankQuery);

$topAlumniNames = [];
$topAlumniScores = [];
while($row = mysqli_fetch_assoc($alumniRes)) {
    $topAlumniNames[] = $row['first_name'];
    $topAlumniScores[] = $row['score'];
}

// 4. REAL RECENT ACTIVITY (For the stats-table.php)
$activityQuery = "
    (SELECT created_at as ts, 'New Alumni Joined' as action, CONCAT(first_name, ' ', last_name) as target 
     FROM users 
     WHERE role='alumni' 
     LIMIT 3)
    UNION
    (SELECT created_at as ts, 'Approved Story' as action, title as target 
     FROM success_stories 
     WHERE status='accepted' 
     LIMIT 2)
    ORDER BY ts DESC LIMIT 5";

$activityRes = mysqli_query($connector, $activityQuery);

// Always check for errors to avoid the "null given" error
if (!$activityRes) {
    die("Table Query Failed: " . mysqli_error($connector));
}