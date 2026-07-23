<?php
// register_vendor_process.php
// สร้างบัญชีผู้ใช้ role=vendor พร้อมร้านค้าสถานะ "pending" (รออนุมัติจากแอดมิน)
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: register_vendor.php");
    exit();
}

$shopName        = trim($_POST["shop_name"] ?? "");
$shopDescription = trim($_POST["shop_description"] ?? "");
$username        = trim($_POST["username"] ?? "");
$password        = trim($_POST["password"] ?? "");
$confirmPassword = trim($_POST["confirm_password"] ?? "");

if ($shopName === "" || $username === "" || $password === "" || $confirmPassword === "") {
    $_SESSION["vendor_register_error"] = "กรุณากรอกข้อมูลให้ครบทุกช่องที่จำเป็น";
    header("Location: register_vendor.php");
    exit();
}

if (strlen($username) < 4) {
    $_SESSION["vendor_register_error"] = "ชื่อผู้ใช้ต้องมีอย่างน้อย 4 ตัวอักษร";
    header("Location: register_vendor.php");
    exit();
}

if (strlen($password) < 6) {
    $_SESSION["vendor_register_error"] = "รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร";
    header("Location: register_vendor.php");
    exit();
}

if ($password !== $confirmPassword) {
    $_SESSION["vendor_register_error"] = "รหัสผ่านทั้งสองช่องไม่ตรงกัน";
    header("Location: register_vendor.php");
    exit();
}

$stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $_SESSION["vendor_register_error"] = "ชื่อผู้ใช้นี้ถูกใช้งานแล้ว";
    header("Location: register_vendor.php");
    exit();
}
$stmt->close();

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// เริ่ม transaction: ต้องสร้างทั้งผู้ใช้และร้านค้าให้สำเร็จพร้อมกัน
$conn->begin_transaction();
try {
    $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'vendor')");
    $stmt->bind_param("ss", $username, $hashedPassword);
    $stmt->execute();
    $newUserId = $conn->insert_id;

    $stmt = $conn->prepare("INSERT INTO shops (vendor_user_id, name, description, status) VALUES (?, ?, ?, 'pending')");
    $stmt->bind_param("iss", $newUserId, $shopName, $shopDescription);
    $stmt->execute();

    $conn->commit();

    $_SESSION["login_success"] = "สมัครร้านค้าสำเร็จ ร้านของคุณอยู่ระหว่างรอแอดมินอนุมัติ กรุณาเข้าสู่ระบบ";
    header("Location: index.php");
    exit();
} catch (Exception $e) {
    $conn->rollback();
    $_SESSION["vendor_register_error"] = "เกิดข้อผิดพลาด กรุณาลองใหม่อีกครั้ง";
    header("Location: register_vendor.php");
    exit();
}
