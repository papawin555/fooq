<?php
// admin/update_menu_status.php
// เปลี่ยนสถานะเมนู (approved / rejected)
require_once "../config.php";
require_role(["admin"], "../index.php");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: menu.php");
    exit();
}

$itemId = (int)($_POST["item_id"] ?? 0);
$status = $_POST["status"] ?? "";
$tab = $_POST["tab"] ?? "all";

$allowedStatus = ["approved", "rejected", "pending"];
if ($itemId > 0 && in_array($status, $allowedStatus, true)) {
    $stmt = $conn->prepare("UPDATE menu_items SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $itemId);
    $stmt->execute();
}

header("Location: menu.php?tab=" . urlencode($tab));
exit();
