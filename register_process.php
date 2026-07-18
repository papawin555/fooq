<?php
// register_process.php
// รับข้อมูลจากฟอร์ม register.php แล้วบันทึกผู้ใช้ใหม่ลงฐานข้อมูล
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: register.php");
    exit();
}

$username = trim($_POST["username"] ?? "");
$password = trim($_POST["password"] ?? "");
$confirmPassword = trim($_POST["confirm_password"] ?? "");

// ตรวจสอบข้อมูลเบื้องต้น
if ($username === "" || $password === "" || $confirmPassword === "") {
    $_SESSION["register_error"] = "กรุณากรอกข้อมูลให้ครบทุกช่อง";
    header("Location: register.php");
    exit();
}

if (strlen($username) < 4) {
    $_SESSION["register_error"] = "ชื่อผู้ใช้ต้องมีอย่างน้อย 4 ตัวอักษร";
    header("Location: register.php");
    exit();
}

if (strlen($password) < 6) {
    $_SESSION["register_error"] = "รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร";
    header("Location: register.php");
    exit();
}

if ($password !== $confirmPassword) {
    $_SESSION["register_error"] = "รหัสผ่านทั้งสองช่องไม่ตรงกัน";
    header("Location: register.php");
    exit();
}

// ตรวจสอบว่ามีชื่อผู้ใช้นี้อยู่แล้วหรือไม่
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $_SESSION["register_error"] = "ชื่อผู้ใช้นี้ถูกใช้งานแล้ว";
    header("Location: register.php");
    exit();
}
$stmt->close();

// เข้ารหัสรหัสผ่านก่อนบันทึก (bcrypt)
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $hashedPassword);

if ($stmt->execute()) {
    // สมัครสำเร็จ -> ให้กลับไปหน้า login พร้อมข้อความแจ้ง (สีเขียว)
    $_SESSION["login_success"] = "สมัครสมาชิกสำเร็จ กรุณาเข้าสู่ระบบ";
    header("Location: index.php");
    exit();
} else {
    $_SESSION["register_error"] = "เกิดข้อผิดพลาด กรุณาลองใหม่อีกครั้ง";
    header("Location: register.php");
    exit();
}
