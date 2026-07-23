<?php
// vendor/menu.php
// รายการเมนูของร้านตัวเอง - เพิ่ม/แก้ไข/ลบได้ (เพิ่มใหม่ต้องรอแอดมินอนุมัติเสมอ)
require_once "../config.php";
require_role(["vendor"], "../index.php");

$activePage = "menu";
$vendorId = (int)$_SESSION["user_id"];
$shop = get_vendor_shop($conn, $vendorId);

$items = [];
if ($shop) {
    $stmt = $conn->prepare(
        "SELECT mi.id, mi.name, mi.price, mi.status, mi.is_featured, c.name AS category_name
         FROM menu_items mi
         LEFT JOIN categories c ON mi.category_id = c.id
         WHERE mi.shop_id = ?
         ORDER BY mi.id DESC"
    );
    $stmt->bind_param("i", $shop["id"]);
    $stmt->execute();
    $items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FOOQ ร้านค้า - เมนูของฉัน</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="admin-container">
        <?php include "../includes/vendor_topbar.php"; ?>

        <div class="admin-body">
            <?php if (!$shop): ?>
                <div class="empty-state">ไม่พบข้อมูลร้านค้าของคุณ กรุณาติดต่อผู้ดูแลระบบ</div>
            <?php else: ?>

                <div class="section-header">
                    <div class="section-title" style="font-size:14px;">เมนูของฉัน</div>
                    <a href="menu_form.php" class="btn-small btn-approve">+ เพิ่มเมนูใหม่</a>
                </div>

                <div class="alert" style="background:#fff8e6; color:#8a6d00; border:1px solid #f3e3ab; font-size:12px;">
                    เมนูที่เพิ่มใหม่ทุกครั้งจะเริ่มที่สถานะ "รอตรวจสอบ" จนกว่าแอดมินจะอนุมัติ
                </div>

                <?php if (empty($items)): ?>
                    <div class="empty-state">คุณยังไม่มีเมนู กด "เพิ่มเมนูใหม่" เพื่อเริ่มต้น</div>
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
                                </div>
                                <div style="margin-top:6px;"><?php status_badge($item["status"]); ?></div>
                            </div>
                            <div class="data-row-actions">
                                <a href="menu_form.php?id=<?php echo (int)$item['id']; ?>" class="btn-small btn-edit">แก้ไข</a>
                                <form action="delete_menu_item.php" method="POST" onsubmit="return confirm('ลบเมนูนี้ใช่หรือไม่?');">
                                    <input type="hidden" name="item_id" value="<?php echo (int)$item['id']; ?>">
                                    <button type="submit" class="btn-small btn-delete">ลบ</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

            <?php endif; ?>
        </div>
    </div>
</body>
</html>
