<?php
session_start();
include 'includes/header.php';
require_once 'config/database.php';
$db = (new Database())->getConnection();

if (!isset($_SESSION['customer'])) {
    header("Location: login.php");
    exit;
}

$customer = $_SESSION['customer'];

// Lấy danh sách đơn hàng
$stmt = $db->prepare("SELECT * FROM orders WHERE customer_phone=? ORDER BY created_at DESC");
$stmt->execute([$customer['phone']]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>👤 Tài khoản của bạn</h2>
<p><b>Họ tên:</b> <?= $customer['full_name'] ?></p>
<p><b>Email:</b> <?= $customer['email'] ?></p>
<p><b>Số điện thoại:</b> <?= $customer['phone'] ?></p>

<h4 class="mt-4">📦 Đơn hàng của bạn</h4>
<table class="table table-bordered">
  <tr>
    <th>Mã đơn</th><th>Tổng tiền</th><th>Trạng thái</th><th>Ngày đặt</th><th>Chi tiết</th>
  </tr>
  <?php foreach ($orders as $o): ?>
  <tr>
    <td>#<?= $o['id'] ?></td>
    <td><?= number_format($o['final_amount'],0,",",".") ?> đ</td>
    <td><?= $o['status'] ?></td>
    <td><?= $o['created_at'] ?></td>
    <td><a href="order_detail.php?id=<?= $o['id'] ?>" class="btn btn-sm btn-primary">Xem</a></td>
  </tr>
  <?php endforeach; ?>
</table>

<a href="logout.php" class="btn btn-danger mt-3">🚪 Đăng xuất</a>

<?php include 'includes/footer.php'; ?>

