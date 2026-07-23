<?php
// includes/vendor_topbar.php
// ใช้ร่วมกันทุกหน้าในโซนร้านค้า ต้องตั้งตัวแปร $activePage ก่อน include (dashboard | menu)
?>
<div class="admin-topbar">
    <div>
        <div class="brand">FOOQ ร้านค้า</div>
        <span class="role-tag">สวัสดี, <?php echo htmlspecialchars($_SESSION["username"]); ?></span>
    </div>
    <a href="../logout.php" class="logout-link">ออกจากระบบ</a>
</div>
<div class="admin-nav">
    <a href="dashboard.php" class="<?php echo $activePage === "dashboard" ? "active" : ""; ?>">ภาพรวม</a>
    <a href="menu.php" class="<?php echo $activePage === "menu" ? "active" : ""; ?>">เมนูของฉัน</a>
</div>
