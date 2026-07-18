<?php
// config.php
// ไฟล์เชื่อมต่อฐานข้อมูล - ไฟล์นี้จะถูกเรียกใช้จากทุกหน้าที่ต้องคุยกับฐานข้อมูล

$host = "localhost";
$dbUsername = "root";   // ค่าเริ่มต้นของ XAMPP คือ root
$dbPassword = "";       // ค่าเริ่มต้นของ XAMPP คือค่าว่าง
$dbName = "fooq_db";

// สร้างการเชื่อมต่อด้วย MySQLi
$conn = new mysqli($host, $dbUsername, $dbPassword, $dbName);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("เชื่อมต่อฐานข้อมูลไม่สำเร็จ: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// เริ่ม session ทุกหน้าที่ include ไฟล์นี้ (ถ้ายังไม่ได้เริ่ม)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ฟังก์ชันที่ใช้ร่วมกันหลายหน้า (นับตะกร้า, วาดการ์ดเมนู, ฯลฯ)
require_once __DIR__ . "/includes/functions.php";
?>
