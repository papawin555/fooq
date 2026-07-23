<?php
// vendor/save_menu_item.php
// บันทึกเมนูของร้านตัวเอง
// - เพิ่มใหม่ -> status ตั้งเป็น 'pending' เสมอ (ต้องรอแอดมินอนุมัติทุกครั้งตามที่กำหนด)
// - แก้ไขของเดิม -> แก้ไขข้อมูลได้โดยไม่เปลี่ยนสถานะที่อนุมัติไปแล้ว
require_once "../config.php";
require_role(["vendor"], "../index.php");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: menu.php");
    exit();
}

$vendorId = (int)$_SESSION["user_id"];
$shop = get_vendor_shop($conn, $vendorId);

if (!$shop) {
    header("Location: dashboard.php");
    exit();
}

$itemId = (int)($_POST["item_id"] ?? 0);
$name = trim($_POST["name"] ?? "");
$price = (float)($_POST["price"] ?? 0);
$categoryId = $_POST["category_id"] !== "" ? (int)$_POST["category_id"] : null;

if ($name === "" || $price <= 0) {
    header("Location: menu.php");
    exit();
}

if ($itemId > 0) {
    // แก้ไขเมนูเดิม - ต้องเป็นของร้านตัวเองเท่านั้น ไม่เปลี่ยนสถานะอนุมัติ
    $stmt = $conn->prepare(
        "UPDATE menu_items SET name = ?, price = ?, category_id = ?
         WHERE id = ? AND shop_id = ?"
    );
    $stmt->bind_param("sdiii", $name, $price, $categoryId, $itemId, $shop["id"]);
    $stmt->execute();
} else {
    // เพิ่มเมนูใหม่ - เริ่มที่สถานะ pending เสมอ
    $stmt = $conn->prepare(
        "INSERT INTO menu_items (shop_id, category_id, name, price, is_featured, status)
         VALUES (?, ?, ?, ?, 0, 'pending')"
    );
    $stmt->bind_param("iisd", $shop["id"], $categoryId, $name, $price);
    $stmt->execute();
}

header("Location: menu.php");
exit();
