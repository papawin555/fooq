<?php
// login_process.php
// รับข้อมูลจากฟอร์ม index.php แล้วตรวจสอบกับฐานข้อมูล
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

$username = trim($_POST["username"] ?? "");
$password = trim($_POST["password"] ?? "");

if ($username === "" || $password === "") {
    $_SESSION["login_error"] = "กรุณากรอกชื่อผู้ใช้และรหัสผ่าน";
    header("Location: index.php");
    exit();
}

// ใช้ prepared statement ป้องกัน SQL Injection
$stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    // ตรวจสอบรหัสผ่านที่เข้ารหัสไว้
    if (password_verify($password, $user["password"])) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["username"] = $user["username"];
        $_SESSION["role"] = $user["role"];

        // พาไปหน้าที่เหมาะกับบทบาทของผู้ใช้
        if ($user["role"] === "admin") {
            header("Location: admin/dashboard.php");
        } elseif ($user["role"] === "vendor") {
            header("Location: vendor/dashboard.php");
        } else {
            header("Location: dashboard.php");
        }
        exit();
    }
}

// ถ้าไม่พบผู้ใช้ หรือรหัสผ่านผิด
$_SESSION["login_error"] = "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง";
header("Location: index.php");
exit();
