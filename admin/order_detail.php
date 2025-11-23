<?php
session_start();
require_once '../config/database.php';
$db = (new Database())->getConnection();

$id = $_GET['id'] ?? 0;
$stmt = $db->prepare("SELECT * FROM orders WHERE id=?");
$stmt->execute([$id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    echo "<div class='alert alert-danger'>❌ Đơn hàng không tồn tại!</div>";
    exit;
}

$stmt = $db->prepare("SELECT * FROM order_items WHERE order_id=?");
$stmt->execute([$id]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Chi tiết đơn hàng - Admin</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container my-4">
  <h2>📄 Chi tiết đơn hàng #<?= $order['id'] ?></h2>
  <p><b>Khách hàng:</b> <?= $order['customer_name'] ?> (<?= $order['customer_phone'] ?>)</p>
  <p><b>Địa chỉ giao hàng:</b> <?= $order['shipping_address'] ?></p>
  <p><b>Ghi chú:</b> <?= $order['note'] ?: "Không có" ?></p>
  <p><b>Trạng thái:</b> <?= $order['status'] ?></p>
  <p><b>Tổng tiền:</b> <span class="text-danger fw-bold"><?= number_format($order['final_amount'],0,",",".") ?> đ</span></p>

  <h4>Sản phẩm trong đơn</h4>
  <table class="table table-bordered">
    <tr><th>Sản phẩm</th><th>Số lượng</th><th>Giá</th><th>Tạm tính</th></tr>
    <?php foreach ($items as $it): ?>
    <tr>
      <td><?= $it['product_name'] ?></td>
      <td><?= $it['quantity'] ?></td>
      <td><?= number_format($it['price'],0,",",".") ?> đ</td>
      <td><?= number_format($it['subtotal'],0,",",".") ?> đ</td>
    </tr>
    <?php endforeach; ?>
  </table>

  <a href="orders.php" class="btn btn-secondary mt-3">⬅ Quay lại</a>
</div>
</body>
</html>
