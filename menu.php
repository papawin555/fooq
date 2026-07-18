<?php
// menu.php
// แสดงเมนูทั้งหมด (ปลายทางของลิงก์ "ทั้งหมด" ในหน้าแรก)
require_once "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit();
}

$items = $conn->query("SELECT id, name, price FROM menu_items ORDER BY id")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FOOQ - เมนูทั้งหมด</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="shop-container">
        <div class="shop-body" style="padding-top:22px;">
            <div class="page-title-bar">
                <a href="dashboard.php" class="back-link">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"></path><path d="M12 19l-7-7 7-7"></path></svg>
                </a>
                <h2>เมนูทั้งหมด</h2>
            </div>

            <?php if (empty($items)): ?>
                <div class="empty-state">ยังไม่มีเมนูในระบบ</div>
            <?php else: ?>
                <div class="menu-grid">
                    <?php foreach ($items as $item): ?>
                        <?php render_menu_card($item, "menu.php"); ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
