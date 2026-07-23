<?php
// admin/shops.php
// รายการร้านค้าทั้งหมด - แอดมินอนุมัติ/ปฏิเสธได้จากหน้านี้
require_once "../config.php";
require_role(["admin"], "../index.php");

$activePage = "shops";

$tab = $_GET["tab"] ?? "all";
$validTabs = ["all", "pending", "approved", "rejected"];
if (!in_array($tab, $validTabs, true)) {
    $tab = "all";
}

if ($tab === "all") {
    $shops = $conn->query(
        "SELECT s.id, s.name, s.description, s.status, s.created_at, u.username
         FROM shops s JOIN users u ON u.id = s.vendor_user_id
         ORDER BY s.created_at DESC"
    )->fetch_all(MYSQLI_ASSOC);
} else {
    $stmt = $conn->prepare(
        "SELECT s.id, s.name, s.description, s.status, s.created_at, u.username
         FROM shops s JOIN users u ON u.id = s.vendor_user_id
         WHERE s.status = ?
         ORDER BY s.created_at DESC"
    );
    $stmt->bind_param("s", $tab);
    $stmt->execute();
    $shops = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FOOQ Admin - ร้านค้า</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="admin-container">
        <?php include "../includes/admin_topbar.php"; ?>

        <div class="admin-body">
            <div class="tab-row">
                <a href="shops.php?tab=all" class="<?php echo $tab === "all" ? "active" : ""; ?>">ทั้งหมด</a>
                <a href="shops.php?tab=pending" class="<?php echo $tab === "pending" ? "active" : ""; ?>">รอตรวจสอบ</a>
                <a href="shops.php?tab=approved" class="<?php echo $tab === "approved" ? "active" : ""; ?>">อนุมัติแล้ว</a>
                <a href="shops.php?tab=rejected" class="<?php echo $tab === "rejected" ? "active" : ""; ?>">ถูกปฏิเสธ</a>
            </div>

            <?php if (empty($shops)): ?>
                <div class="empty-state">ไม่มีร้านค้าในหมวดนี้</div>
            <?php else: ?>
                <?php foreach ($shops as $shop): ?>
                    <div class="data-row">
                        <div class="data-row-info">
                            <div class="data-row-title"><?php echo htmlspecialchars($shop["name"]); ?></div>
                            <div class="data-row-sub">
                                โดย <?php echo htmlspecialchars($shop["username"]); ?>
                                <?php if (!empty($shop["description"])): ?>
                                    · <?php echo htmlspecialchars($shop["description"]); ?>
                                <?php endif; ?>
                            </div>
                            <div style="margin-top:6px;"><?php status_badge($shop["status"]); ?></div>
                        </div>
                        <div class="data-row-actions">
                            <?php if ($shop["status"] !== "approved"): ?>
                                <form action="update_shop_status.php" method="POST">
                                    <input type="hidden" name="shop_id" value="<?php echo (int)$shop['id']; ?>">
                                    <input type="hidden" name="status" value="approved">
                                    <input type="hidden" name="tab" value="<?php echo htmlspecialchars($tab); ?>">
                                    <button type="submit" class="btn-small btn-approve">อนุมัติ</button>
                                </form>
                            <?php endif; ?>
                            <?php if ($shop["status"] !== "rejected"): ?>
                                <form action="update_shop_status.php" method="POST">
                                    <input type="hidden" name="shop_id" value="<?php echo (int)$shop['id']; ?>">
                                    <input type="hidden" name="status" value="rejected">
                                    <input type="hidden" name="tab" value="<?php echo htmlspecialchars($tab); ?>">
                                    <button type="submit" class="btn-small btn-reject">ปฏิเสธ</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
