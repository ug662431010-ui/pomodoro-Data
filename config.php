<?php
// กำหนดค่าการเชื่อมต่อ (โปรดเปลี่ยนค่าเหล่านี้)
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root'); 
define('DB_PASSWORD', ''); // **แก้ไขเป็นสตริงว่าง**
define('DB_NAME', 'pomodoro_db'); 

// สร้างการเชื่อมต่อ
$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("ERROR: Could not connect. " . $conn->connect_error);
}
?>