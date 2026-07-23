<?php
// category.php
// แสดงเมนูเฉพาะหมวดหมู่ที่เลือกจากหน้าแรก
require_once "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit();
}

$categoryId = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

$stmt = $conn->prepare("SELECT id, name, icon FROM categories WHERE id = ?");
$stmt->bind_param("i", $categoryId);
$stmt->execute();
$category = $stmt->get_result()->fetch_assoc();

if (!$category) {
    header("Location: menu.php");
    exit();
}

$stmt = $conn->prepare(
    "SELECT mi.id, mi.name, mi.price, s.name AS shop_name FROM menu_items mi
     LEFT JOIN shops s ON mi.shop_id = s.id
     WHERE mi.category_id = ? AND mi.status = 'approved' AND (mi.shop_id IS NULL OR s.status = 'approved')
     ORDER BY mi.id"
);
$stmt->bind_param("i", $categoryId);
$stmt->execute();
$items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$redirectTarget = "category.php?id=" . $categoryId;
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FOOQ - <?php echo htmlspecialchars($category["name"]); ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="shop-container">
        <div class="shop-body" style="padding-top:22px;">
            <div class="page-title-bar">
                <a href="dashboard.php" class="back-link">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"></path><path d="M12 19l-7-7 7-7"></path></svg>
                </a>
                <h2><?php echo $category["icon"] . " " . htmlspecialchars($category["name"]); ?></h2>
            </div>

            <?php if (empty($items)): ?>
                <div class="empty-state">ยังไม่มีเมนูในหมวดหมู่นี้</div>
            <?php else: ?>
                <div class="menu-grid">
                    <?php foreach ($items as $item): ?>
                        <?php render_menu_card($item, $redirectTarget); ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
