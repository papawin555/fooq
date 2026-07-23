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
// ถ้า $item มี key "shop_name" จะแสดงชื่อร้านใต้ชื่อเมนูด้วย
function render_menu_card($item, $redirect) {
    ?>
    <div class="menu-card">
        <div class="menu-card-img"></div>
        <div class="menu-card-body">
            <div class="menu-card-name"><?php echo htmlspecialchars($item["name"]); ?></div>
            <?php if (!empty($item["shop_name"])): ?>
                <div class="menu-card-shop">โดย <?php echo htmlspecialchars($item["shop_name"]); ?></div>
            <?php endif; ?>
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

// บังคับว่าต้องล็อกอินและมี role ตรงตามที่กำหนด ไม่งั้นเด้งไปหน้า login
// $loginPath คือ path ของ index.php มองจากไฟล์ปัจจุบัน (เช่น "index.php" หรือ "../index.php")
function require_role($allowedRoles, $loginPath = "index.php") {
    if (!isset($_SESSION["user_id"]) || !in_array($_SESSION["role"] ?? "", $allowedRoles, true)) {
        header("Location: " . $loginPath);
        exit();
    }
}

// ดึงร้านค้าของแม่ค้า/พ่อค้าที่ล็อกอินอยู่ (แต่ละ vendor มีร้านเดียว)
function get_vendor_shop($conn, $vendorUserId) {
    $stmt = $conn->prepare("SELECT id, name, description, status, created_at FROM shops WHERE vendor_user_id = ? LIMIT 1");
    $stmt->bind_param("i", $vendorUserId);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// ป้ายสถานะ (pending/approved/rejected) แบบสีในตัว ใช้ซ้ำได้ทั้งฝั่งแอดมินและร้านค้า
function status_badge($status) {
    $labels = [
        "pending"  => ["รอตรวจสอบ", "status-pending"],
        "approved" => ["อนุมัติแล้ว", "status-approved"],
        "rejected" => ["ถูกปฏิเสธ", "status-rejected"],
    ];
    [$label, $class] = $labels[$status] ?? [$status, "status-pending"];
    echo '<span class="status-badge ' . $class . '">' . htmlspecialchars($label) . '</span>';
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
