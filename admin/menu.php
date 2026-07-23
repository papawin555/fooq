<?php
// admin/menu.php
// รายการเมนูทั้งหมดในระบบ (ทั้งของแอดมินเองและของทุกร้านค้า) - อนุมัติ/ปฏิเสธ/แก้ไข/ลบได้
require_once "../config.php";
require_role(["admin"], "../index.php");

$activePage = "menu";

$tab = $_GET["tab"] ?? "all";
$validTabs = ["all", "pending", "approved", "rejected"];
if (!in_array($tab, $validTabs, true)) {
    $tab = "all";
}

$sql = "SELECT mi.id, mi.name, mi.price, mi.status, mi.is_featured, s.name AS shop_name, c.name AS category_name
        FROM menu_items mi
        LEFT JOIN shops s ON mi.shop_id = s.id
        LEFT JOIN categories c ON mi.category_id = c.id";

if ($tab === "all") {
    $sql .= " ORDER BY mi.id DESC";
    $items = $conn->query($sql)->fetch_all(MYSQLI_ASSOC);
} else {
    $sql .= " WHERE mi.status = ? ORDER BY mi.id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $tab);
    $stmt->execute();
    $items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FOOQ Admin - เมนู</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="admin-container">
        <?php include "../includes/admin_topbar.php"; ?>

        <div class="admin-body">
            <div class="section-header">
                <div class="section-title" style="font-size:14px;">จัดการเมนู</div>
                <a href="menu_form.php" class="btn-small btn-approve">+ เพิ่มเมนูใหม่</a>
            </div>

            <div class="tab-row">
                <a href="menu.php?tab=all" class="<?php echo $tab === "all" ? "active" : ""; ?>">ทั้งหมด</a>
                <a href="menu.php?tab=pending" class="<?php echo $tab === "pending" ? "active" : ""; ?>">รอตรวจสอบ</a>
                <a href="menu.php?tab=approved" class="<?php echo $tab === "approved" ? "active" : ""; ?>">อนุมัติแล้ว</a>
                <a href="menu.php?tab=rejected" class="<?php echo $tab === "rejected" ? "active" : ""; ?>">ถูกปฏิเสธ</a>
            </div>

            <?php if (empty($items)): ?>
                <div class="empty-state">ไม่มีเมนูในหมวดนี้</div>
            <?php else: ?>
                <?php foreach ($items as $item): ?>
                    <div class="data-row">
                        <div class="data-row-info">
                            <div class="data-row-title">
                                <?php echo htmlspecialchars($item["name"]); ?>
                                <?php if ($item["is_featured"]): ?><span title="เมนูโปรโมชัน">⭐</span><?php endif; ?>
                            </div>
                            <div class="data-row-sub">
                                $<?php echo number_format((float)$item["price"], 0); ?>
                                · <?php echo htmlspecialchars($item["category_name"] ?? "ไม่ระบุหมวดหมู่"); ?>
                                · <?php echo $item["shop_name"] ? "ร้าน " . htmlspecialchars($item["shop_name"]) : "เมนูกลาง"; ?>
                            </div>
                            <div style="margin-top:6px;"><?php status_badge($item["status"]); ?></div>
                        </div>
                        <div class="data-row-actions">
                            <?php if ($item["status"] !== "approved"): ?>
                                <form action="update_menu_status.php" method="POST">
                                    <input type="hidden" name="item_id" value="<?php echo (int)$item['id']; ?>">
                                    <input type="hidden" name="status" value="approved">
                                    <input type="hidden" name="tab" value="<?php echo htmlspecialchars($tab); ?>">
                                    <button type="submit" class="btn-small btn-approve">อนุมัติ</button>
                                </form>
                            <?php endif; ?>
                            <?php if ($item["status"] !== "rejected"): ?>
                                <form action="update_menu_status.php" method="POST">
                                    <input type="hidden" name="item_id" value="<?php echo (int)$item['id']; ?>">
                                    <input type="hidden" name="status" value="rejected">
                                    <input type="hidden" name="tab" value="<?php echo htmlspecialchars($tab); ?>">
                                    <button type="submit" class="btn-small btn-reject">ปฏิเสธ</button>
                                </form>
                            <?php endif; ?>
                            <a href="menu_form.php?id=<?php echo (int)$item['id']; ?>" class="btn-small btn-edit">แก้ไข</a>
                            <form action="delete_menu_item.php" method="POST" onsubmit="return confirm('ลบเมนูนี้ใช่หรือไม่?');">
                                <input type="hidden" name="item_id" value="<?php echo (int)$item['id']; ?>">
                                <input type="hidden" name="tab" value="<?php echo htmlspecialchars($tab); ?>">
                                <button type="submit" class="btn-small btn-delete">ลบ</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
