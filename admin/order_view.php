<?php
include 'includes/header.php';
require_once '../config/database.php';
$db = (new Database())->getConnection();

$id = $_GET['id'] ?? 0;
$stmt = $db->prepare("SELECT * FROM orders WHERE id=?");
$stmt->execute([$id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    echo "<div class='alert alert-danger'>❌ Đơn hàng không tồn tại!</div>";
    include 'includes/footer.php'; exit;
}

$items = $db->prepare("SELECT * FROM order_items WHERE order_id=?");
$items->execute([$id]);
$items = $items->fetchAll(PDO::FETCH_ASSOC);
?>
<h2>📄 Chi tiết đơn hàng #<?= $order['order_code'] ?></h2>
<p><b>Khách hàng:</b> <?= $order['customer_name'] ?> - <?= $order['customer_phone'] ?></p>
<p><b>Địa chỉ:</b> <?= $order['shipping_address'] ?></p>
<p><b>Trạng thái:</b> <?= $order['status'] ?></p>

<h4>Sản phẩm</h4>
<table class="table table-bordered">
  <tr>
    <th>Tên sản phẩm</th><th>Size</th><th>Màu</th><th>Số lượng</th><th>Giá</th><th>Tạm tính</th>
  </tr>
  <?php foreach($items as $it): ?>
  <tr>
    <td><?= $it['product_name'] ?></td>
    <td><?= $it['size'] ?></td>
    <td><?= $it['color'] ?></td>
    <td><?= $it['quantity'] ?></td>
    <td><?= number_format($it['price'],0,",",".") ?> đ</td>
    <td><?= number_format($it['subtotal'],0,",",".") ?> đ</td>
  </tr>
  <?php endforeach; ?>
</table>

<p><b>Tổng cộng:</b> <span class="text-danger fs-5"><?= number_format($order['final_amount'],0,",",".") ?> đ</span></p>
<a href="orders.php" class="btn btn-secondary">⬅ Quay lại</a>
<?php include 'includes/footer.php'; ?>
