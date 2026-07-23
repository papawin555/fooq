<?php
// admin/update_shop_status.php
// เปลี่ยนสถานะร้านค้า (approved / rejected)
require_once "../config.php";
require_role(["admin"], "../index.php");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: shops.php");
    exit();
}

$shopId = (int)($_POST["shop_id"] ?? 0);
$status = $_POST["status"] ?? "";
$tab = $_POST["tab"] ?? "all";

$allowedStatus = ["approved", "rejected", "pending"];
if ($shopId > 0 && in_array($status, $allowedStatus, true)) {
    $stmt = $conn->prepare("UPDATE shops SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $shopId);
    $stmt->execute();
}

header("Location: shops.php?tab=" . urlencode($tab));
exit();
