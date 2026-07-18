<?php
// includes/functions.php
// ฟังก์ชันที่ใช้ร่วมกันหลายหน้า (นับตะกร้า, วาดการ์ดเมนู)

function get_cart_count($conn, $user_id) {
    $stmt = $conn->prepare("SELECT COALESCE(SUM(quantity), 0) AS cnt FROM cart_items WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    return (int)$row["cnt"];
}

// วาดการ์ดเมนูหนึ่งใบ พร้อมปุ่ม + ที่กดแล้วเพิ่มลงตะกร้าได้จริง
// $redirect คือหน้าที่จะกลับมาแสดงผลหลังกดเพิ่ม (กันไม่ให้หลุดออกจากหน้าปัจจุบัน)
function render_menu_card($item, $redirect) {
    ?>
    <div class="menu-card">
        <div class="menu-card-img"></div>
        <div class="menu-card-body">
            <div class="menu-card-name"><?php echo htmlspecialchars($item["name"]); ?></div>
            <div class="menu-card-footer">
                <span class="menu-card-price">$<?php echo number_format((float)$item["price"], 0); ?></span>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="item_id" value="<?php echo (int)$item["id"]; ?>">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($redirect); ?>">
                    <button type="submit" class="menu-add-btn" title="เพิ่มลงตะกร้า">+</button>
                </form>
            </div>
        </div>
    </div>
    <?php
}

// ป้องกัน open redirect: อนุญาตเฉพาะ path ภายในเว็บของเราเอง (ไม่ขึ้นต้นด้วย http หรือ //)
function safe_redirect_target($path, $fallback = "dashboard.php") {
    if (empty($path)) return $fallback;
    if (preg_match('#^https?://#i', $path) || str_starts_with($path, "//")) {
        return $fallback;
    }
    return $path;
}
?>
