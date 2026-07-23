<?php
// index.php
// หน้าเข้าสู่ระบบ (หน้าแรกของเว็บ)
require_once "config.php";

// ถ้าล็อกอินอยู่แล้ว ให้เด้งไปหน้าที่เหมาะกับบทบาทของผู้ใช้
if (isset($_SESSION["user_id"])) {
    if (($_SESSION["role"] ?? "") === "admin") {
        header("Location: admin/dashboard.php");
    } elseif (($_SESSION["role"] ?? "") === "vendor") {
        header("Location: vendor/dashboard.php");
    } else {
        header("Location: dashboard.php");
    }
    exit();
}

$error = "";
if (isset($_SESSION["login_error"])) {
    $error = $_SESSION["login_error"];
    unset($_SESSION["login_error"]);
}

$success = "";
if (isset($_SESSION["login_success"])) {
    $success = $_SESSION["login_success"];
    unset($_SESSION["login_success"]);
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FOOQ - เข้าสู่ระบบ</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <div class="app-container">
        <div class="app-header">
            <h1>FOOQ</h1>
        </div>

        <div class="form-box">
            <h2>เข้าสู่ระบบ</h2>

            <?php if (!empty($success)): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form action="login_process.php" method="POST">
                <div class="form-group">
                    <label for="username">ชื่อผู้ใช้</label>
                    <input type="text" id="username" name="username" required>
                </div>

                <div class="form-group">
                    <label for="password">รหัสผ่าน</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <button type="submit" class="btn-primary">เข้าสู่ระบบ</button>
            </form>

            <div class="form-footer">
                ยังไม่มีบัญชี? <a href="register.php">สมัครสมาชิก</a>
            </div>
            <div class="form-footer" style="margin-top:6px;">
                เป็นแม่ค้า/พ่อค้า? <a href="register_vendor.php">สมัครเป็นร้านค้า</a>
            </div>
        </div>
    </div>

</body>
</html>
