<?php
// admin/menu_form.php
// ฟอร์มเพิ่ม/แก้ไขเมนู (ใช้ทั้งสองกรณี: มี ?id= คือแก้ไข, ไม่มีคือเพิ่มใหม่)
// เมนูที่แอดมินเพิ่มเอง/แก้ไขเอง จะอนุมัติทันที (shop_id เป็น NULL เสมอ = เมนูกลาง)
require_once "../config.php";
require_role(["admin"], "../index.php");

$activePage = "menu";

$itemId = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
$item = ["id" => 0, "name" => "", "price" => "", "category_id" => "", "is_featured" => 0];
$isEdit = false;

if ($itemId > 0) {
    $stmt = $conn->prepare("SELECT id, name, price, category_id, is_featured FROM menu_items WHERE id = ? AND shop_id IS NULL");
    $stmt->bind_param("i", $itemId);
    $stmt->execute();
    $found = $stmt->get_result()->fetch_assoc();
    if ($found) {
        $item = $found;
        $isEdit = true;
    }
}

$categories = $conn->query("SELECT id, name FROM categories ORDER BY id")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FOOQ Admin - <?php echo $isEdit ? "แก้ไขเมนู" : "เพิ่มเมนู"; ?></title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="admin-container">
        <?php include "../includes/admin_topbar.php"; ?>

        <div class="admin-body admin-form-page">
            <div class="page-title-bar">
                <a href="menu.php" class="back-link">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"></path><path d="M12 19l-7-7 7-7"></path></svg>
                </a>
                <h2><?php echo $isEdit ? "แก้ไขเมนู" : "เพิ่มเมนูใหม่"; ?></h2>
            </div>

            <?php if ($itemId > 0 && !$isEdit): ?>
                <div class="alert alert-error">ไม่พบเมนูนี้ในเมนูกลาง (อาจเป็นเมนูของร้านค้า ซึ่งแก้ไขไม่ได้จากหน้านี้)</div>
            <?php endif; ?>

            <form action="save_menu_item.php" method="POST">
                <input type="hidden" name="item_id" value="<?php echo (int)$item['id']; ?>">

                <div class="form-group">
                    <label for="name">ชื่อเมนู</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($item['name']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="price">ราคา ($)</label>
                    <input type="number" id="price" name="price" step="0.01" min="0" value="<?php echo htmlspecialchars($item['price']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="category_id">หมวดหมู่</label>
                    <select id="category_id" name="category_id" style="width:100%; padding:12px 14px; background-color:#f0f0f0; border:1px solid #e5e5e5; border-radius:6px; font-size:14px;">
                        <option value="">-- ไม่ระบุ --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo (int)$cat['id']; ?>" <?php echo ((string)$cat['id'] === (string)$item['category_id']) ? "selected" : ""; ?>>
                                <?php echo htmlspecialchars($cat['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="checkbox-row">
                    <input type="checkbox" id="is_featured" name="is_featured" value="1" <?php echo $item['is_featured'] ? "checked" : ""; ?>>
                    <label for="is_featured" style="margin:0;">ใช้เป็นเมนูโปรโมชันหน้าแรก (จะแทนที่ตัวเดิม)</label>
                </div>

                <button type="submit" class="btn-primary"><?php echo $isEdit ? "บันทึกการแก้ไข" : "เพิ่มเมนู"; ?></button>
            </form>
        </div>
    </div>
</body>
</html>
