<?php
include 'includes/header.php';
require_once '../config/database.php';
$db = (new Database())->getConnection();

$id = $_GET['id'] ?? 0;

// Kiểm tra đơn hàng
$stmt = $db->prepare("SELECT * FROM orders WHERE id=?");
$stmt->execute([$id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    echo "<div class='alert alert-danger'>❌ Đơn hàng không tồn tại!</div>";
    include 'includes/footer.php'; exit;
}

// Xóa chi tiết đơn hàng
$db->prepare("DELETE FROM order_items WHERE order_id=?")->execute([$id]);

// Xóa đơn hàng
$db->prepare("DELETE FROM orders WHERE id=?")->execute([$id]);

echo "<div class='alert alert-success'>✅ Đã xóa đơn hàng!</div>";
echo "<a href='orders.php' class='btn btn-primary mt-3'>Quay lại</a>";

include 'includes/footer.php';
