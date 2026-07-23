<?php
// admin/delete_menu_item.php
// ลบเมนู (แอดมินลบได้ทั้งเมนูกลางและเมนูของร้านค้า เพื่อการกลั่นกรองเนื้อหา)
require_once "../config.php";
require_role(["admin"], "../index.php");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: menu.php");
    exit();
}

$itemId = (int)($_POST["item_id"] ?? 0);
$tab = $_POST["tab"] ?? "all";

if ($itemId > 0) {
    $stmt = $conn->prepare("DELETE FROM menu_items WHERE id = ?");
    $stmt->bind_param("i", $itemId);
    $stmt->execute();
}

header("Location: menu.php?tab=" . urlencode($tab));
exit();
