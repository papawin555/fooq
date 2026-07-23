<?php
// admin/dashboard.php
// ภาพรวมสำหรับแอดมิน: จำนวนร้านค้า/เมนูที่รอตรวจสอบ
require_once "../config.php";
require_role(["admin"], "../index.php");

$activePage = "dashboard";

$pendingShops = $conn->query("SELECT COUNT(*) AS cnt FROM shops WHERE status = 'pending'")->fetch_assoc()["cnt"];
$approvedShops = $conn->query("SELECT COUNT(*) AS cnt FROM shops WHERE status = 'approved'")->fetch_assoc()["cnt"];
$pendingMenu = $conn->query("SELECT COUNT(*) AS cnt FROM menu_items WHERE status = 'pending'")->fetch_assoc()["cnt"];
$totalMenu = $conn->query("SELECT COUNT(*) AS cnt FROM menu_items")->fetch_assoc()["cnt"];
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FOOQ Admin - ภาพรวม</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="admin-container">
        <?php include "../includes/admin_topbar.php"; ?>

        <div class="admin-body">
            <div class="stat-grid">
                <div class="stat-card">
                    <div class="stat-number"><?php echo (int)$pendingShops; ?></div>
                    <div class="stat-label">ร้านค้ารออนุมัติ</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo (int)$approvedShops; ?></div>
                    <div class="stat-label">ร้านค้าที่อนุมัติแล้ว</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo (int)$pendingMenu; ?></div>
                    <div class="stat-label">เมนูรออนุมัติ</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo (int)$totalMenu; ?></div>
                    <div class="stat-label">เมนูทั้งหมดในระบบ</div>
                </div>
            </div>

            <?php if ($pendingShops > 0): ?>
                <div class="alert" style="background:#fff8e6; color:#8a6d00; border:1px solid #f3e3ab;">
                    มีร้านค้า <?php echo (int)$pendingShops; ?> ร้านรอการอนุมัติ — <a href="shops.php?tab=pending" style="color:#8a6d00; font-weight:700;">ไปตรวจสอบ</a>
                </div>
            <?php endif; ?>

            <?php if ($pendingMenu > 0): ?>
                <div class="alert" style="background:#fff8e6; color:#8a6d00; border:1px solid #f3e3ab;">
                    มีเมนู <?php echo (int)$pendingMenu; ?> รายการรอการอนุมัติ — <a href="menu.php?tab=pending" style="color:#8a6d00; font-weight:700;">ไปตรวจสอบ</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
