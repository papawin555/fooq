<?php
// cart.php
// แสดงตะกร้าสินค้าของผู้ใช้ พร้อมปุ่มเพิ่ม/ลด/ลบ และยืนยันคำสั่งซื้อ
require_once "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit();
}

$userId = (int)$_SESSION["user_id"];

// ยืนยันคำสั่งซื้อ (เดโม: ล้างตะกร้าแล้วแจ้งว่าสั่งซื้อสำเร็จ)
if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["checkout"] ?? "") === "1") {
    $stmt = $conn->prepare("DELETE FROM cart_items WHERE user_id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $_SESSION["checkout_success"] = "สั่งซื้อสำเร็จ ขอบคุณที่ใช้บริการ FOOQ";
    header("Location: cart.php");
    exit();
}

$checkoutMessage = "";
if (isset($_SESSION["checkout_success"])) {
    $checkoutMessage = $_SESSION["checkout_success"];
    unset($_SESSION["checkout_success"]);
}

$stmt = $conn->prepare(
    "SELECT ci.menu_item_id, ci.quantity, mi.name, mi.price
     FROM cart_items ci
     JOIN menu_items mi ON mi.id = ci.menu_item_id
     WHERE ci.user_id = ?
     ORDER BY ci.added_at DESC"
);
$stmt->bind_param("i", $userId);
$stmt->execute();
$cartRows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$total = 0;
foreach ($cartRows as $row) {
    $total += $row["price"] * $row["quantity"];
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FOOQ - ตะกร้าสินค้า</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="shop-container">
        <div class="shop-body" style="padding-top:22px;">
            <div class="page-title-bar">
                <a href="dashboard.php" class="back-link">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"></path><path d="M12 19l-7-7 7-7"></path></svg>
                </a>
                <h2>ตะกร้าสินค้า</h2>
            </div>

            <?php if (!empty($checkoutMessage)): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($checkoutMessage); ?></div>
            <?php endif; ?>

            <?php if (empty($cartRows)): ?>
                <div class="empty-state">ตะกร้าของคุณยังว่างอยู่<br><a href="dashboard.php" style="color:#3c6e47; font-weight:600;">เลือกซื้อเมนู &rsaquo;</a></div>
            <?php else: ?>

                <?php foreach ($cartRows as $row): ?>
                    <div class="cart-item">
                        <div class="cart-item-img"></div>
                        <div class="cart-item-info">
                            <div class="cart-item-name"><?php echo htmlspecialchars($row["name"]); ?></div>
                            <div class="cart-item-price">$<?php echo number_format((float)$row["price"], 0); ?> / ชิ้น</div>
                        </div>
                        <div class="qty-control">
                            <form action="add_to_cart.php" method="POST" class="qty-form">
                                <input type="hidden" name="item_id" value="<?php echo (int)$row['menu_item_id']; ?>">
                                <input type="hidden" name="action" value="decrease">
                                <input type="hidden" name="redirect" value="cart.php">
                                <button type="submit" class="qty-btn">−</button>
                            </form>
                            <span class="qty-value"><?php echo (int)$row["quantity"]; ?></span>
                            <form action="add_to_cart.php" method="POST" class="qty-form">
                                <input type="hidden" name="item_id" value="<?php echo (int)$row['menu_item_id']; ?>">
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="redirect" value="cart.php">
                                <button type="submit" class="qty-btn">+</button>
                            </form>
                            <form action="add_to_cart.php" method="POST" class="remove-form">
                                <input type="hidden" name="item_id" value="<?php echo (int)$row['menu_item_id']; ?>">
                                <input type="hidden" name="action" value="remove">
                                <input type="hidden" name="redirect" value="cart.php">
                                <button type="submit" class="remove-btn">ลบ</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>

                <div class="cart-summary">
                    <div class="cart-total-row">
                        <span>ยอดรวม</span>
                        <span>$<?php echo number_format($total, 0); ?></span>
                    </div>
                    <form action="cart.php" method="POST">
                        <input type="hidden" name="checkout" value="1">
                        <button type="submit" class="btn-primary">ยืนยันคำสั่งซื้อ</button>
                    </form>
                </div>

            <?php endif; ?>
        </div>
    </div>
</body>
</html>
