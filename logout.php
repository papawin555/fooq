<?php
// logout.php
// ล้าง session แล้วส่งกลับไปหน้าเข้าสู่ระบบ
require_once "config.php";

$_SESSION = [];
session_destroy();

header("Location: index.php");
exit();
