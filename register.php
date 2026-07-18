<?php
// register.php
// หน้าสมัครสมาชิก
require_once "config.php";

if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";
if (isset($_SESSION["register_error"])) {
    $error = $_SESSION["register_error"];
    unset($_SESSION["register_error"]);
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FOOQ - สมัครสมาชิก</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <div class="app-container">
        <div class="app-header">
            <h1>FOOQ</h1>
        </div>

        <div class="form-box">
            <h2>สมัครสมาชิก</h2>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form action="register_process.php" method="POST">
                <div class="form-group">
                    <label for="username">ชื่อผู้ใช้</label>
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

                <button type="submit" class="btn-primary">สมัครสมาชิก</button>
            </form>

            <div class="form-footer">
                มีบัญชีอยู่แล้ว? <a href="index.php">เข้าสู่ระบบ</a>
            </div>
        </div>
    </div>

</body>
</html>
