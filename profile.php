<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require_once 'config.php'; 

$user_id = $_SESSION['user_id'];
$message = '';

// 1. จัดการการอัปเดตข้อมูล (ถ้ามีการส่งฟอร์ม)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_profile'])) {
    // Note: ตาราง users ของคุณมีแค่ user_id, username, email, password, created_at
    // เราจะอนุญาตให้อัปเดตเฉพาะ username และ email ในตัวอย่างนี้ 
    // ถ้าคุณต้องการเพิ่ม field อื่น (เช่น full_name) ต้องเพิ่มในตาราง users ก่อน
    
    $new_username = $conn->real_escape_string($_POST['username']);
    $new_email = $conn->real_escape_string($_POST['email']);
    
    $update_sql = "UPDATE users SET username = ?, email = ? WHERE user_id = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("ssi", $new_username, $new_email, $user_id);

    if ($update_stmt->execute()) {
        $message = "Profile updated successfully! Username changed to: " . $new_username;
        $_SESSION['username'] = $new_username; // อัปเดต Session
    } else {
        $message = "Error updating profile: " . $conn->error;
    }
}

// 2. ดึงข้อมูลผู้ใช้ปัจจุบันเพื่อแสดงผล
$sql = "SELECT username, email FROM users WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user_data = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background: linear-gradient(135deg, #74ABE2, #5563DE); display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .profile-container { background: #fff; padding: 40px 35px; border-radius: 15px; box-shadow: 0 8px 25px rgba(0, 0, 0, 0.25); width: 400px; text-align: center; }
        /* ใช้ CSS อื่นๆ จาก login.php มาวางที่นี่ */
        .message { padding: 10px; margin-bottom: 20px; border-radius: 5px; font-weight: 600; text-align: center; font-size: 14px; }
        .success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .form-group { margin-bottom: 15px; text-align: left; }
        label { display: block; margin-bottom: 5px; font-weight: 600; color: #555; }
        input[type="text"], input[type="email"] { width: 100%; padding: 10px 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 15px; }
        button { width: 100%; padding: 12px; background-color: #5563DE; color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 17px; font-weight: 600; margin-top: 15px; }
        .back-link { display: block; margin-top: 15px; color: #5563DE; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>
    <div class="profile-container">
        <h2>Your Profile</h2>
        <?php if ($message) echo "<p class='message success'>$message</p>"; ?>
        
        <form method="POST">
            <input type="hidden" name="update_profile" value="1">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user_data['username']); ?>" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user_data['email']); ?>" required>
            </div>
            
            <button type="submit">Save Changes</button>
        </form>
        <a href="index.php" class="back-link">← Back to Timer</a>
    </div>
</body>
</html>