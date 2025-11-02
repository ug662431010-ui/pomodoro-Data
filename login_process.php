<?php
session_start();
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password']; // รหัสผ่านที่ผู้ใช้กรอก
    $task_name = $conn->real_escape_string($_POST['task_name']);
    $task_description = $conn->real_escape_string($_POST['task_description']);

    // 1. ตรวจสอบการล็อกอิน
    $sql_user = "SELECT user_id, username, password FROM users WHERE email = ?";
    if ($stmt = $conn->prepare($sql_user)) {
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            
            // **[สำคัญ]:** โปรดตรวจสอบว่ารหัสผ่านของคุณถูก Hash ด้วยฟังก์ชันอะไร (เช่น password_verify)
            // ในตัวอย่างนี้ สมมติว่าใช้ password_verify กับ PASSWORD_DEFAULT
            // ถ้าใช้ md5/sha1 ต้องปรับโค้ดนี้
            if (password_verify($password, $user['password'])) { 
                
                // 2. บันทึกกิจกรรมใหม่ในตาราง activities
                $user_id = $user['user_id'];
                $sql_activity = "INSERT INTO activities (user_id, task_name, task_description, start_time) VALUES (?, ?, ?, NOW())";
                
                $stmt_activity = $conn->prepare($sql_activity);
                $stmt_activity->bind_param("iss", $user_id, $task_name, $task_description);
                $stmt_activity->execute();

                // 3. ตั้งค่า Session และ redirect
                $_SESSION['user_id'] = $user_id;
                $_SESSION['username'] = $user['username'];
                $_SESSION['current_task_name'] = $task_name;
                $_SESSION['current_activity_id'] = $conn->insert_id; // ID กิจกรรมล่าสุดที่เพิ่งบันทึก

                header("Location: index.php");
                exit();
            } else {
                $_SESSION['error'] = "Invalid email or password.";
            }
        } else {
            $_SESSION['error'] = "No account found with that email.";
        }
        $stmt->close();
    } else {
         $_SESSION['error'] = "Database query error.";
    }
    header("Location: login.php");
    exit();
}
?>