<?php
// register_vendor.php
// หน้าสมัครเป็นร้านค้า (แม่ค้า/พ่อค้า) - สมัครแล้วร้านจะอยู่ในสถานะ "รออนุมัติ" จนกว่าแอดมินจะอนุมัติ
require_once "config.php";

if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";
if (isset($_SESSION["vendor_register_error"])) {
    $error = $_SESSION["vendor_register_error"];
    unset($_SESSION["vendor_register_error"]);
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FOOQ - สมัครเป็นร้านค้า</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <div class="app-container">
        <div class="app-header">
            <h1>FOOQ</h1>
        </div>

        <div class="form-box">
            <h2>สมัครเป็นร้านค้า</h2>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <div class="alert" style="background:#fff8e6; color:#8a6d00; border:1px solid #f3e3ab;">
                หลังสมัคร ร้านของคุณจะอยู่ในสถานะ "รอตรวจสอบ" จนกว่าแอดมินจะอนุมัติ จึงจะเริ่มขายในแอปได้
            </div>

            <form action="register_vendor_process.php" method="POST">
                <div class="form-group">
                    <label for="shop_name">ชื่อร้านค้า</label>
                    <input type="text" id="shop_name" name="shop_name" required>
                </div>

                <div class="form-group">
                    <label for="shop_description">รายละเอียดร้าน (ไม่บังคับ)</label>
                    <input type="text" id="shop_description" name="shop_description">
                </div>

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

                <button type="submit" class="btn-primary">สมัครเป็นร้านค้า</button>
            </form>

            <div class="form-footer">
                มีบัญชีอยู่แล้ว? <a href="index.php">เข้าสู่ระบบ</a>
            </div>
        </div>
    </div>

</body>
</html>
