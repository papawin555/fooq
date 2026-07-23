<?php
// add_to_cart.php
// รับคำสั่งเพิ่ม/ลด/ลบสินค้าในตะกร้า แล้วเด้งกลับไปหน้าเดิมที่กดมา
require_once "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: dashboard.php");
    exit();
}

$userId   = (int)$_SESSION["user_id"];
$itemId   = isset($_POST["item_id"]) ? (int)$_POST["item_id"] : 0;
$action   = $_POST["action"] ?? "add";           // add | decrease | remove
$redirect = safe_redirect_target($_POST["redirect"] ?? "", "dashboard.php");

if ($itemId <= 0) {
    header("Location: " . $redirect);
    exit();
}

if ($action === "remove") {
    $stmt = $conn->prepare("DELETE FROM cart_items WHERE user_id = ? AND menu_item_id = ?");
    $stmt->bind_param("ii", $userId, $itemId);
    $stmt->execute();

} elseif ($action === "decrease") {
    $stmt = $conn->prepare("SELECT quantity FROM cart_items WHERE user_id = ? AND menu_item_id = ?");
    $stmt->bind_param("ii", $userId, $itemId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    if ($row) {
        if ((int)$row["quantity"] <= 1) {
            $del = $conn->prepare("DELETE FROM cart_items WHERE user_id = ? AND menu_item_id = ?");
            $del->bind_param("ii", $userId, $itemId);
            $del->execute();
        } else {
            $upd = $conn->prepare("UPDATE cart_items SET quantity = quantity - 1 WHERE user_id = ? AND menu_item_id = ?");
            $upd->bind_param("ii", $userId, $itemId);
            $upd->execute();
        }
    }

} else {
    // ก่อนเพิ่ม ตรวจสอบว่าเมนูนี้ผ่านการอนุมัติแล้วจริง (กันการปลอม item_id เพื่อสั่งเมนูที่ยังไม่อนุมัติ)
    $check = $conn->prepare(
        "SELECT mi.id FROM menu_items mi
         LEFT JOIN shops s ON mi.shop_id = s.id
         WHERE mi.id = ? AND mi.status = 'approved' AND (mi.shop_id IS NULL OR s.status = 'approved')"
    );
    $check->bind_param("i", $itemId);
    $check->execute();
    $valid = $check->get_result()->fetch_assoc();

    if ($valid) {
        // เพิ่มสินค้า (ถ้ามีอยู่แล้วให้บวกจำนวนเพิ่ม)
        $stmt = $conn->prepare(
            "INSERT INTO cart_items (user_id, menu_item_id, quantity) VALUES (?, ?, 1)
             ON DUPLICATE KEY UPDATE quantity = quantity + 1"
        );
        $stmt->bind_param("ii", $userId, $itemId);
        $stmt->execute();
    }
}

header("Location: " . $redirect);
exit();
