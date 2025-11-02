<?php
session_start();
// ล้างตัวแปรเซสชันทั้งหมด
$_SESSION = array();
session_destroy();

// นำผู้ใช้กลับไปหน้าล็อกอิน
header("Location: login.php");
exit();
?>