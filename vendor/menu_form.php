<?php
// vendor/menu_form.php
// ฟอร์มเพิ่ม/แก้ไขเมนูของร้านตัวเอง
require_once "../config.php";
require_role(["vendor"], "../index.php");

$activePage = "menu";
$vendorId = (int)$_SESSION["user_id"];
$shop = get_vendor_shop($conn, $vendorId);

if (!$shop) {
    header("Location: dashboard.php");
    exit();
}

$itemId = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
$item = ["id" => 0, "name" => "", "price" => "", "category_id" => ""];
$isEdit = false;

if ($itemId > 0) {
    $stmt = $conn->prepare("SELECT id, name, price, category_id FROM menu_items WHERE id = ? AND shop_id = ?");
    $stmt->bind_param("ii", $itemId, $shop["id"]);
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
    <title>FOOQ ร้านค้า - <?php echo $isEdit ? "แก้ไขเมนู" : "เพิ่มเมนู"; ?></title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="admin-container">
        <?php include "../includes/vendor_topbar.php"; ?>

        <div class="admin-body admin-form-page">
            <div class="page-title-bar">
                <a href="menu.php" class="back-link">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"></path><path d="M12 19l-7-7 7-7"></path></svg>
                </a>
                <h2><?php echo $isEdit ? "แก้ไขเมนู" : "เพิ่มเมนูใหม่"; ?></h2>
            </div>

            <?php if ($itemId > 0 && !$isEdit): ?>
                <div class="alert alert-error">ไม่พบเมนูนี้ในร้านของคุณ</div>
            <?php endif; ?>

            <?php if (!$isEdit): ?>
                <div class="alert" style="background:#fff8e6; color:#8a6d00; border:1px solid #f3e3ab; font-size:12px;">
                    เมนูใหม่จะถูกส่งไปรออนุมัติจากแอดมินก่อนแสดงในแอปให้ลูกค้าเห็น
                </div>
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

                <button type="submit" class="btn-primary"><?php echo $isEdit ? "บันทึกการแก้ไข" : "ส่งเมนูเพื่อรออนุมัติ"; ?></button>
            </form>
        </div>
    </div>
</body>
</html>
