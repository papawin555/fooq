<?php
// profile.php
// หน้าโปรไฟล์ผู้ใช้ที่ล็อกอินอยู่ + ปุ่มออกจากระบบ
require_once "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit();
}

$stmt = $conn->prepare("SELECT username, created_at FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION["user_id"]);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$initial = strtoupper(mb_substr($user["username"], 0, 1));
$memberSince = date("d/m/Y", strtotime($user["created_at"]));
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FOOQ - โปรไฟล์</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="shop-container">
        <div class="shop-body" style="padding-top:22px;">
            <div class="page-title-bar">
                <a href="dashboard.php" class="back-link">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"></path><path d="M12 19l-7-7 7-7"></path></svg>
                </a>
                <h2>โปรไฟล์</h2>
            </div>

            <div class="profile-avatar"><?php echo htmlspecialchars($initial); ?></div>
            <div class="profile-name"><?php echo htmlspecialchars($user["username"]); ?></div>
            <div class="profile-meta">สมาชิกตั้งแต่ <?php echo $memberSince; ?></div>

            <div class="profile-actions">
                <a href="logout.php" class="btn-logout">ออกจากระบบ</a>
            </div>
        </div>
    </div>
</body>
</html>
