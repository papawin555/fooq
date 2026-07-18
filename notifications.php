<?php
// notifications.php
// รายการแจ้งเตือน (ตอนนี้เป็นข้อมูลตัวอย่างในไฟล์ ยังไม่ได้ดึงจากฐานข้อมูล)
require_once "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit();
}

$notifications = [
    ["icon" => "🎉", "title" => "โปรโมชันใหม่", "body" => "ป้านันท์ ซิกเนเจอร์สมูทตี้ ลดสูงสุด 15%", "time" => "วันนี้"],
    ["icon" => "🛒", "title" => "ตะกร้าของคุณ", "body" => "อย่าลืมสินค้าที่ค้างอยู่ในตะกร้า", "time" => "เมื่อวาน"],
    ["icon" => "✅", "title" => "ยินดีต้อนรับสู่ FOOQ", "body" => "ขอบคุณที่สมัครสมาชิกกับเรา", "time" => "3 วันที่แล้ว"],
];
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FOOQ - การแจ้งเตือน</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="shop-container">
        <div class="shop-body" style="padding-top:22px;">
            <div class="page-title-bar">
                <a href="dashboard.php" class="back-link">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"></path><path d="M12 19l-7-7 7-7"></path></svg>
                </a>
                <h2>การแจ้งเตือน</h2>
            </div>

            <?php foreach ($notifications as $notif): ?>
                <div class="notif-item">
                    <div class="notif-icon"><?php echo $notif["icon"]; ?></div>
                    <div class="notif-text">
                        <div class="notif-title"><?php echo htmlspecialchars($notif["title"]); ?></div>
                        <div class="notif-body"><?php echo htmlspecialchars($notif["body"]); ?></div>
                        <div class="notif-time"><?php echo htmlspecialchars($notif["time"]); ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
