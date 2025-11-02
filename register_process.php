<?php
session_start();
// 1. เรียกใช้ไฟล์เชื่อมต่อฐานข้อมูล (MySQLi)
include 'connect.php';

// ล้างข้อผิดพลาดเก่า
unset($_SESSION['error']); 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 2. รับข้อมูลจากฟอร์ม Register
    $username = $conn->real_escape_string($_POST['username']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password']; // รหัสผ่านที่ผู้ใช้ป้อน

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // 4. ตรวจสอบว่า Email ถูกใช้ไปแล้วหรือไม่
    $stmt_check = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
    $stmt_check->bind_param("s", $email);
    $stmt_check->execute();
    $stmt_check->store_result();
    
    if ($stmt_check->num_rows > 0) {
        $_SESSION['error'] = "This email is already registered.";
        $stmt_check->close();
        $conn->close();
        header("Location: register.php"); 
        exit();
    }
    $stmt_check->close();

    // 5. เตรียม SQL สำหรับการเพิ่มผู้ใช้ใหม่
    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    
    // ใช้ bind_param ของ MySQLi (แก้ปัญหา Error เดิมของคุณ)
    // "s"s"s" หมายถึง binding 3 ตัวแปรที่เป็น string
    if ($stmt) {
        $stmt->bind_param("sss", $username, $email, $hashed_password);

        if ($stmt->execute()) {
            // สำเร็จ! ให้ล็อกอินผู้ใช้และนำทางไปหน้า Timer
            $_SESSION['user_id'] = $stmt->insert_id;
            $_SESSION['username'] = $username;
            
            // นำทางไปหน้า Login เพื่อให้ผู้ใช้กำหนด Task ก่อน
           $_SESSION['success'] = "Registration successful! Please log in to start your Pomodoro.";
header("Location: login.php"); // <--- Redirection ไปที่หน้า Login
exit();

        } else {
            $_SESSION['error'] = "Error during registration: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $_SESSION['error'] = "Database error: " . $conn->error;
    }

    $conn->close();
    header("Location: register.php"); 
    exit();
} else {
    
    header("Location: login.php");
    exit();
}
?>