<?php session_start(); // ✅ PHP Code ทำงานได้เมื่อเป็นไฟล์ .php ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Start Task</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        /* CSS ของคุณมีการปรับปรุงเล็กน้อย */
        * { box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body {
            background: linear-gradient(135deg, #74ABE2, #5563DE);
            display: flex; justify-content: center; align-items: center;
            height: 100vh; margin: 0;
        }
        .login-container {
            background: #fff; padding: 40px 35px; border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.25);
            width: 400px; text-align: center;
        }
        h2 { margin-bottom: 25px; color: #333; font-weight: 700; }
        .form-group { margin-bottom: 15px; text-align: left; }
        label { display: block; margin-bottom: 5px; font-weight: 600; color: #555; }
        input[type="text"], input[type="email"], input[type="password"], textarea, select {
            width: 100%; padding: 10px 12px; border: 1px solid #ddd; border-radius: 8px;
            font-size: 15px; transition: border-color 0.3s; resize: vertical;
        }
        input:focus, textarea:focus, select:focus {
            border-color: #5563DE; outline: none;
        }
        button {
            width: 100%; padding: 12px; background-color: #5563DE; color: white;
            border: none; border-radius: 8px; cursor: pointer; font-size: 17px;
            font-weight: 600; margin-top: 15px; transition: background-color 0.3s;
        }
        button:hover { background-color: #4552bf; }

        /* CSS สำหรับแสดง Error/Success Message */
        .message { padding: 10px; margin-bottom: 20px; border-radius: 5px; font-weight: 600; text-align: center; font-size: 14px; }
        .error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }

        .bottom-text { margin-top: 20px; font-size: 14px; color: #666; }
        .bottom-text a { color: #5563DE; text-decoration: none; font-weight: 600; }
        .bottom-text a:hover { text-decoration: underline; }

        /* เพิ่มในส่วน <style> ใน login.php และ register.php */

.password-wrapper {
    /* ทำให้เป็นจุดอ้างอิงสำหรับปุ่ม */
    position: relative; 
}

.password-wrapper input {
    /* ให้ input มีพื้นที่สำหรับปุ่มข้างใน */
    padding-right: 40px !important; 
}

.toggle-password {
    position: absolute;
    top: 50%;
    right: 10px; /* ตำแหน่งด้านขวา */
    transform: translateY(-50%);
    cursor: pointer;
    user-select: none; /* ป้องกันการเลือกตัวอักษร */
    color: #666; /* สีไอคอน */
    font-size: 18px;
    transition: color 0.2s;
}

.toggle-password:hover {
    color: #333;
}
    </style>
</head>
<body>
    <div class="login-container">
        <?php
            // แสดงข้อความผิดพลาด
            if (isset($_SESSION['error'])) {
                echo '<p class="message error">' . htmlspecialchars($_SESSION['error']) . '</p>';
                unset($_SESSION['error']);
            }
            // แสดงข้อความสำเร็จ (มักมาจากการลงทะเบียนสำเร็จ)
            if (isset($_SESSION['success'])) {
                echo '<p class="message success">' . htmlspecialchars($_SESSION['success']) . '</p>';
                unset($_SESSION['success']);
            }
        ?>
        
        <h2>Login & Start Task</h2> 
        
        <form action="login_process.php" method="POST">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="example@mail.com" required>
            </div>

            <div class="form-group password-group"> <label for="password">Password</label>
    <div class="password-wrapper"> <input type="password" id="password" name="password" required>
        <span class="toggle-password" onclick="togglePasswordVisibility('password')">
            👁️ </span>
    </div>
</div>

            <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">

            <div class="form-group">
                <label for="task_name">Task Name</label>
                <input type="text" id="task_name" name="task_name" placeholder="Enter your current task name" required>
            </div>

            <div class="form-group">
                <label for="task_description">Task Description</label>
                <textarea id="task_description" name="task_description" rows="2" placeholder="Describe your task briefly"></textarea>
            </div>

            <button type="submit">Login and start</button>

            <p class="bottom-text">
                Don't have an account? <a href="register.php">Register Now</a>
            </p>
        </form>
    </div>

    <script>
    // ฟังก์ชันสำหรับสลับประเภทของช่องกรอกรหัสผ่าน
    function togglePasswordVisibility(id) {
        const passwordInput = document.getElementById(id);
        const toggleIcon = passwordInput.parentElement.querySelector('.toggle-password');

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text'; // เปลี่ยนเป็น Text เพื่อแสดงรหัสผ่าน
            toggleIcon.innerHTML = '🔒'; // เปลี่ยนไอคอนเป็นรูปกุญแจ/ซ่อน
        } else {
            passwordInput.type = 'password'; // เปลี่ยนกลับเป็น Password เพื่อซ่อน
            toggleIcon.innerHTML = '👁️'; // เปลี่ยนไอคอนเป็นรูปดวงตา/แสดง
        }
    }
</script>
</body>
</html>