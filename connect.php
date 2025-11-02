<?php
/**
 * ไฟล์: connect.php
 * หน้าที่: จัดการการเชื่อมต่อฐานข้อมูล MySQLi
 *
 * กรุณาแก้ไข $username และ $password ให้ตรงกับการตั้งค่า Server ของคุณ
 */

$servername = "localhost";
$username = "root";       // เปลี่ยนเป็นชื่อผู้ใช้ MySQL ของคุณ
$password = "";           // เปลี่ยนเป็นรหัสผ่าน MySQL ของคุณ
$dbname = "pomodoro_db";

// สร้างการเชื่อมต่อ
$conn = new mysqli($servername, $username, $password, $dbname);

// ตรวจสอบสถานะการเชื่อมต่อ
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// กำหนดชุดตัวอักษรเป็น UTF-8 (สำคัญสำหรับภาษาไทย)
$conn->set_charset("utf8mb4");

// ไฟล์นี้จะถูก include ในทุกสคริปต์ PHP ที่ต้องใช้ฐานข้อมูล
?>