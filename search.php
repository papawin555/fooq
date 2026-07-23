<?php
// search.php
// ค้นหาเมนูจากคำค้นหาในช่อง search ที่หน้าแรก
require_once "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit();
}

$keyword = trim($_GET["q"] ?? "");
$items = [];

if ($keyword !== "") {
    $stmt = $conn->prepare(
        "SELECT mi.id, mi.name, mi.price, s.name AS shop_name FROM menu_items mi
         LEFT JOIN shops s ON mi.shop_id = s.id
         WHERE mi.name LIKE ? AND mi.status = 'approved' AND (mi.shop_id IS NULL OR s.status = 'approved')
         ORDER BY mi.id"
    );
    $likeKeyword = "%" . $keyword . "%";
    $stmt->bind_param("s", $likeKeyword);
    $stmt->execute();
    $items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

$redirectTarget = "search.php?q=" . urlencode($keyword);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FOOQ - ค้นหา</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="shop-container">
        <div class="shop-body" style="padding-top:22px;">
            <div class="page-title-bar">
                <a href="dashboard.php" class="back-link">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"></path><path d="M12 19l-7-7 7-7"></path></svg>
                </a>
                <h2>ค้นหาเมนู</h2>
            </div>

            <form action="search.php" method="GET" class="search-bar" style="background:#f0f0f0; margin-bottom:14px;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><path d="M21 21l-4.35-4.35"></path></svg>
                <input type="text" name="q" placeholder="ค้นหา" value="<?php echo htmlspecialchars($keyword); ?>" required>
            </form>

            <?php if ($keyword !== ""): ?>
                <div class="search-info">ผลการค้นหาสำหรับ "<?php echo htmlspecialchars($keyword); ?>" (<?php echo count($items); ?> รายการ)</div>
            <?php endif; ?>

            <?php if ($keyword === ""): ?>
                <div class="empty-state">พิมพ์คำค้นหาเพื่อดูเมนู</div>
            <?php elseif (empty($items)): ?>
                <div class="empty-state">ไม่พบเมนูที่ตรงกับ "<?php echo htmlspecialchars($keyword); ?>"</div>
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
