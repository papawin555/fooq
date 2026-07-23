<?php
// admin/save_menu_item.php
// บันทึกเมนูกลาง (เพิ่มใหม่หรือแก้ไข) - แอดมินเพิ่ม/แก้ไขเองจึงอนุมัติทันที
require_once "../config.php";
require_role(["admin"], "../index.php");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: menu.php");
    exit();
}

$itemId = (int)($_POST["item_id"] ?? 0);
$name = trim($_POST["name"] ?? "");
$price = (float)($_POST["price"] ?? 0);
$categoryId = $_POST["category_id"] !== "" ? (int)$_POST["category_id"] : null;
$isFeatured = isset($_POST["is_featured"]) ? 1 : 0;

if ($name === "" || $price <= 0) {
    header("Location: menu.php");
    exit();
}

// ถ้าตั้งเมนูนี้เป็นโปรโมชัน ให้ปลดเมนูโปรโมชันเดิมออกก่อน (มีได้ทีละ 1 รายการ)
if ($isFeatured) {
    $conn->query("UPDATE menu_items SET is_featured = 0 WHERE is_featured = 1");
}

if ($itemId > 0) {
    // แก้ไขเมนูกลางเดิม (shop_id ต้องเป็น NULL เท่านั้น กันแก้เมนูของร้านค้าจากหน้านี้)
    $stmt = $conn->prepare(
        "UPDATE menu_items SET name = ?, price = ?, category_id = ?, is_featured = ?
         WHERE id = ? AND shop_id IS NULL"
    );
    $stmt->bind_param("sdiii", $name, $price, $categoryId, $isFeatured, $itemId);
    $stmt->execute();
} else {
    // เพิ่มเมนูกลางใหม่ - อนุมัติทันทีเพราะแอดมินเป็นคนเพิ่มเอง
    $stmt = $conn->prepare(
        "INSERT INTO menu_items (shop_id, category_id, name, price, is_featured, status)
         VALUES (NULL, ?, ?, ?, ?, 'approved')"
    );
    $stmt->bind_param("isdi", $categoryId, $name, $price, $isFeatured);
    $stmt->execute();
}

header("Location: menu.php");
exit();
