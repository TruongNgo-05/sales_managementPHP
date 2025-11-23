<?php
include 'includes/header.php';
require_once '../config/database.php';
$db = (new Database())->getConnection();

$id = $_GET['id'] ?? 0;

// Kiểm tra khách hàng
$stmt = $db->prepare("SELECT * FROM customers WHERE id=?");
$stmt->execute([$id]);
$customer = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$customer) {
    echo "<div class='alert alert-danger'>❌ Khách hàng không tồn tại!</div>";
    include 'includes/footer.php'; exit;
}

// Xóa khách hàng (cascading sẽ xóa giỏ hàng, đơn hàng liên quan)
$db->prepare("DELETE FROM customers WHERE id=?")->execute([$id]);

echo "<div class='alert alert-success'>✅ Đã xóa khách hàng!</div>";
echo "<a href='customers.php' class='btn btn-primary mt-3'>Quay lại</a>";

include 'includes/footer.php';
