<?php
// vendor/delete_menu_item.php
// ลบเมนูของร้านตัวเอง (ลบได้เฉพาะเมนูของร้านตัวเองเท่านั้น)
require_once "../config.php";
require_role(["vendor"], "../index.php");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: menu.php");
    exit();
}

$vendorId = (int)$_SESSION["user_id"];
$shop = get_vendor_shop($conn, $vendorId);
$itemId = (int)($_POST["item_id"] ?? 0);

if ($shop && $itemId > 0) {
    $stmt = $conn->prepare("DELETE FROM menu_items WHERE id = ? AND shop_id = ?");
    $stmt->bind_param("ii", $itemId, $shop["id"]);
    $stmt->execute();
}

header("Location: menu.php");
exit();
