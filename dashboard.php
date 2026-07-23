<?php
// dashboard.php
// หน้าหลักร้านค้าหลังเข้าสู่ระบบสำเร็จ
require_once "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit();
}

$userId = (int)$_SESSION["user_id"];
$shopLocation = "โรงอาหารวิทยาลัยเทคนิคพะเยา";

$cartCount = get_cart_count($conn, $userId);

// หมวดหมู่ทั้งหมด
$categories = $conn->query("SELECT id, name, icon FROM categories ORDER BY id")->fetch_all(MYSQLI_ASSOC);

// รายการโปรโมชันเด่น (แสดงในแบนเนอร์) - ต้องอนุมัติแล้วเท่านั้น และถ้าเป็นของร้านค้า ร้านต้องอนุมัติด้วย
$featured = $conn->query(
    "SELECT mi.id, mi.name, mi.price FROM menu_items mi
     LEFT JOIN shops s ON mi.shop_id = s.id
     WHERE mi.is_featured = 1 AND mi.status = 'approved' AND (mi.shop_id IS NULL OR s.status = 'approved')
     LIMIT 1"
)->fetch_assoc();

// เมนูตัวอย่างในหน้าแรก (4 รายการแรก) ที่เหลือกด "ทั้งหมด" เพื่อดูต่อได้
$menuItems = $conn->query(
    "SELECT mi.id, mi.name, mi.price, s.name AS shop_name FROM menu_items mi
     LEFT JOIN shops s ON mi.shop_id = s.id
     WHERE mi.status = 'approved' AND (mi.shop_id IS NULL OR s.status = 'approved')
     ORDER BY mi.id LIMIT 4"
)->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FOOQ - หน้าหลัก</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <div class="shop-container">

        <div class="shop-header">
            <div class="shop-header-top">
                <a href="dashboard.php" class="shop-logo">FOOQ</a>

                <div class="shop-icons">
                    <a href="cart.php" class="icon-btn" title="ตะกร้าสินค้า">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                        <?php if ($cartCount > 0): ?>
                            <span class="icon-badge"><?php echo $cartCount; ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="notifications.php" class="icon-btn" title="การแจ้งเตือน">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
                    </a>
                    <a href="profile.php" class="icon-btn" title="โปรไฟล์">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                    </a>
                </div>
            </div>

            <div class="shop-location">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                <span><?php echo htmlspecialchars($shopLocation); ?></span>
            </div>

            <form action="search.php" method="GET" class="search-bar">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><path d="M21 21l-4.35-4.35"></path></svg>
                <input type="text" name="q" placeholder="ค้นหา" required>
            </form>
        </div>

        <div class="shop-body">

            <div class="section-title" style="margin-bottom:14px;">ร้านยอดนิยม</div>

            <?php if ($featured): ?>
                <div class="promo-banner">
                    <div class="promo-text">
                        <div class="promo-title"><?php echo htmlspecialchars($featured["name"]); ?></div>
                        <div class="promo-sub">up to</div>
                        <div class="promo-big">15<span style="font-size:16px;">%</span></div>
                        <div class="promo-note">*Syarat berlaku</div>
                        <form action="add_to_cart.php" method="POST">
                            <input type="hidden" name="item_id" value="<?php echo (int)$featured["id"]; ?>">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="redirect" value="cart.php">
                            <button type="submit" class="promo-btn" style="border:none; cursor:pointer;">Buy Now</button>
                        </form>
                    </div>
                    <div class="promo-photo"></div>
                </div>
            <?php endif; ?>

            <div class="section-title">Categories</div>
            <div class="categories">
                <?php foreach ($categories as $cat): ?>
                    <a href="category.php?id=<?php echo (int)$cat['id']; ?>" class="category-item">
                        <div class="category-icon"><?php echo $cat["icon"]; ?></div>
                        <span><?php echo htmlspecialchars($cat["name"]); ?></span>
                    </a>
                <?php endforeach; ?>
            </div>

            <div class="section-header">
                <div class="section-title">เมนู</div>
                <a href="menu.php">ทั้งหมด &rsaquo;</a>
            </div>

            <div class="menu-grid">
                <?php foreach ($menuItems as $item): ?>
                    <?php render_menu_card($item, "dashboard.php"); ?>
                <?php endforeach; ?>
            </div>

        </div>
    </div>

</body>
</html>
