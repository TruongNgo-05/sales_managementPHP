<?php
require_once '../config/database.php';
$db = (new Database())->getConnection();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: coupon.php");
    exit;
}

$id = (int)$_GET['id'];

// Kiểm tra tồn tại
$stmt = $db->prepare("SELECT * FROM coupons WHERE id=?");
$stmt->execute([$id]);
$coupon = $stmt->fetch(PDO::FETCH_ASSOC);

if ($coupon) {
    $db->prepare("DELETE FROM coupons WHERE id=?")->execute([$id]);
}

header("Location: coupon.php");
exit;
