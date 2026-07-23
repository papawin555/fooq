<?php
// includes/admin_topbar.php
// ใช้ร่วมกันทุกหน้าในโซนแอดมิน ต้องตั้งตัวแปร $activePage ก่อน include (dashboard | shops | menu)
?>
<div class="admin-topbar">
    <div>
        <div class="brand">FOOQ Admin</div>
        <span class="role-tag">สวัสดี, <?php echo htmlspecialchars($_SESSION["username"]); ?></span>
    </div>
    <a href="../logout.php" class="logout-link">ออกจากระบบ</a>
</div>
<div class="admin-nav">
    <a href="dashboard.php" class="<?php echo $activePage === "dashboard" ? "active" : ""; ?>">ภาพรวม</a>
    <a href="shops.php" class="<?php echo $activePage === "shops" ? "active" : ""; ?>">ร้านค้า</a>
    <a href="menu.php" class="<?php echo $activePage === "menu" ? "active" : ""; ?>">เมนู</a>
</div>
