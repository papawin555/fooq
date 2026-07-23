<?php
// create_admin.php
// สร้างบัญชีแอดมินคนแรกของระบบ - ใช้ได้ครั้งเดียวตอนที่ยังไม่มีแอดมินอยู่เลย
// เมื่อมีแอดมินอยู่แล้ว หน้านี้จะปิดใช้งานตัวเองโดยอัตโนมัติเพื่อความปลอดภัย
require_once "config.php";

$adminCount = $conn->query("SELECT COUNT(*) AS cnt FROM users WHERE role = 'admin'")->fetch_assoc()["cnt"];

$error = "";
$success = "";

if ($adminCount == 0 && $_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = trim($_POST["password"] ?? "");
    $confirmPassword = trim($_POST["confirm_password"] ?? "");

    if ($username === "" || $password === "" || $confirmPassword === "") {
        $error = "กรุณากรอกข้อมูลให้ครบทุกช่อง";
    } elseif (strlen($password) < 6) {
        $error = "รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร";
    } elseif ($password !== $confirmPassword) {
        $error = "รหัสผ่านทั้งสองช่องไม่ตรงกัน";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "ชื่อผู้ใช้นี้ถูกใช้งานแล้ว";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'admin')");
            $stmt->bind_param("ss", $username, $hashedPassword);
            $stmt->execute();
            $success = "สร้างบัญชีแอดมินสำเร็จแล้ว! ไปหน้าเข้าสู่ระบบเพื่อล็อกอินได้เลย";
            $adminCount = 1;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FOOQ - ตั้งค่าบัญชีแอดมิน</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <div class="app-container">
        <div class="app-header">
            <h1>FOOQ</h1>
        </div>

        <div class="form-box">
            <h2>ตั้งค่าบัญชีแอดมิน</h2>

            <?php if ($adminCount > 0): ?>
                <div class="alert alert-success">
                    <?php echo $success !== "" ? htmlspecialchars($success) : "มีบัญชีแอดมินอยู่แล้วในระบบ หน้านี้ถูกปิดใช้งานเพื่อความปลอดภัย"; ?>
                </div>
                <div class="form-footer">
                    <a href="index.php">ไปหน้าเข้าสู่ระบบ</a>
                </div>
            <?php else: ?>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <div class="alert" style="background:#fff8e6; color:#8a6d00; border:1px solid #f3e3ab;">
                    ยังไม่มีแอดมินในระบบ กรอกข้อมูลด้านล่างเพื่อสร้างบัญชีแอดมินคนแรก
                </div>

                <form action="create_admin.php" method="POST">
                    <div class="form-group">
                        <label for="username">ชื่อผู้ใช้แอดมิน</label>
                        <input type="text" id="username" name="username" required>
                    </div>
                    <div class="form-group">
                        <label for="password">รหัสผ่าน</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                    <div class="form-group">
                        <label for="confirm_password">ยืนยันรหัสผ่าน</label>
                        <input type="password" id="confirm_password" name="confirm_password" required>
                    </div>
                    <button type="submit" class="btn-primary">สร้างบัญชีแอดมิน</button>
                </form>

            <?php endif; ?>
        </div>
    </div>

</body>
</html>
