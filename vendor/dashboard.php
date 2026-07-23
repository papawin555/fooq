<?php
// vendor/dashboard.php
// ภาพรวมร้านค้าของแม่ค้า/พ่อค้าที่ล็อกอินอยู่
require_once "../config.php";
require_role(["vendor"], "../index.php");

$activePage = "dashboard";
$vendorId = (int)$_SESSION["user_id"];
$shop = get_vendor_shop($conn, $vendorId);

$stats = ["pending" => 0, "approved" => 0, "rejected" => 0];
if ($shop) {
    $stmt = $conn->prepare("SELECT status, COUNT(*) AS cnt FROM menu_items WHERE shop_id = ? GROUP BY status");
    $stmt->bind_param("i", $shop["id"]);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $stats[$row["status"]] = (int)$row["cnt"];
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FOOQ ร้านค้า - ภาพรวม</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="admin-container">
        <?php include "../includes/vendor_topbar.php"; ?>

        <div class="admin-body">
            <?php if (!$shop): ?>
                <div class="empty-state">ไม่พบข้อมูลร้านค้าของคุณ กรุณาติดต่อผู้ดูแลระบบ</div>
            <?php else: ?>

                <div class="section-block">
                    <div class="section-block-title">ร้านของคุณ</div>
                    <div class="data-row" style="border-bottom:none;">
                        <div class="data-row-info">
                            <div class="data-row-title" style="font-size:15px;"><?php echo htmlspecialchars($shop["name"]); ?></div>
                            <?php if (!empty($shop["description"])): ?>
                                <div class="data-row-sub"><?php echo htmlspecialchars($shop["description"]); ?></div>
                            <?php endif; ?>
                            <div style="margin-top:8px;"><?php status_badge($shop["status"]); ?></div>
                        </div>
                    </div>

                    <?php if ($shop["status"] === "pending"): ?>
                        <div class="alert" style="background:#fff8e6; color:#8a6d00; border:1px solid #f3e3ab;">
                            ร้านของคุณกำลังรอแอดมินตรวจสอบ เมื่ออนุมัติแล้วลูกค้าจะเห็นเมนูของคุณในแอป
                        </div>
                    <?php elseif ($shop["status"] === "rejected"): ?>
                        <div class="alert alert-error">
                            ร้านของคุณถูกปฏิเสธการอนุมัติ กรุณาติดต่อผู้ดูแลระบบสำหรับข้อมูลเพิ่มเติม
                        </div>
                    <?php else: ?>
                        <div class="alert alert-success">
                            ร้านของคุณอนุมัติแล้ว ลูกค้าสามารถสั่งซื้อเมนูที่อนุมัติแล้วของคุณได้
                        </div>
                    <?php endif; ?>
                </div>

                <div class="stat-grid">
                    <div class="stat-card">
                        <div class="stat-number"><?php echo $stats["pending"]; ?></div>
                        <div class="stat-label">เมนูรออนุมัติ</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number"><?php echo $stats["approved"]; ?></div>
                        <div class="stat-label">เมนูอนุมัติแล้ว</div>
                    </div>
                </div>

                <a href="menu.php" class="btn-primary" style="display:block; text-align:center; text-decoration:none;">จัดการเมนูของฉัน</a>

            <?php endif; ?>
        </div>
    </div>
</body>
</html>
