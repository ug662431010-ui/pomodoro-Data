<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['current_activity_id'])) {
    header("Location: index.php");
    exit();
}

$activity_id = $_SESSION['current_activity_id'];
$user_id = $_SESSION['user_id'];

// 1. ดึง start_time เพื่อคำนวณระยะเวลา
$sql_select = "SELECT start_time FROM activities WHERE id = ? AND user_id = ? AND end_time IS NULL";
$stmt_select = $conn->prepare($sql_select);
$stmt_select->bind_param("ii", $activity_id, $user_id);
$stmt_select->execute();
$result = $stmt_select->get_result();

if ($row = $result->fetch_assoc()) {
    $start_time = strtotime($row['start_time']);
    $end_time = time();
    $duration_seconds = $end_time - $start_time;
    $duration_minutes = round($duration_seconds / 60);

    // 2. อัปเดต end_time และ duration_minutes
    $sql_update = "UPDATE activities SET end_time = NOW(), duration_minutes = ? WHERE id = ?";
    $stmt_update = $conn->prepare($sql_update);
    $stmt_update->bind_param("ii", $duration_minutes, $activity_id);
    $stmt_update->execute();

    // 3. ล้างค่ากิจกรรมปัจจุบันใน Session
    unset($_SESSION['current_task_name']);
    unset($_SESSION['current_activity_id']);
    
    $_SESSION['message'] = "Task completed! Time spent: $duration_minutes minutes.";
} else {
    $_SESSION['message'] = "Error: Cannot find active task or task already ended.";
}

header("Location: index.php");
exit();
?>