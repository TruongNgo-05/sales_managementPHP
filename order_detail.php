<?php
session_start();
include 'includes/header.php';
require_once 'config/database.php';
$db = (new Database())->getConnection();

if (!isset($_SESSION['customer'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'] ?? 0;

// Lấy thông tin đơn hàng
$stmt = $db->prepare("SELECT * FROM orders WHERE id=?");
$stmt->execute([$id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    echo "<div class='alert alert-danger'>❌ Đơn hàng không tồn tại!</div>";
    include 'includes/footer.php'; exit;
}

// Kiểm tra quyền: chỉ cho chủ nhân đơn hàng xem
$customer = $_SESSION['customer'];
if ($order['customer_phone'] != $customer['phone']) {
    echo "<div class='alert alert-danger'>🚫 Bạn không có quyền xem đơn này!</div>";
    include 'includes/footer.php'; exit;
}

// Nếu khách bấm "Hủy đơn"
if (isset($_POST['cancel'])) {
    if ($order['status'] == 'pending') {
        $stmt = $db->prepare("UPDATE orders SET status='cancelled' WHERE id=?");
        $stmt->execute([$id]);
        $order['status'] = 'cancelled';
        echo "<div class='alert alert-success'>✅ Đơn hàng đã được hủy thành công!</div>";
    } else {
        echo "<div class='alert alert-warning'>⚠️ Đơn hàng không thể hủy vì đã được xử lý!</div>";
    }
}

// Lấy danh sách sản phẩm trong đơn
$stmt = $db->prepare("SELECT * FROM order_items WHERE order_id=?");
$stmt->execute([$id]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>📄 Chi tiết đơn hàng #<?= $order['id'] ?></h2>
<p><b>Khách hàng:</b> <?= $order['customer_name'] ?> (<?= $order['customer_phone'] ?>)</p>
<p><b>Địa chỉ giao hàng:</b> <?= $order['shipping_address'] ?></p>
<p><b>Ghi chú:</b> <?= $order['note'] ?: "Không có" ?></p>
<p><b>Trạng thái đơn hàng:</b> 
   <span class="badge bg-<?= $order['status']=='pending'?'warning':($order['status']=='cancelled'?'danger':'success') ?>">
     <?= $order['status'] ?>
   </span>
</p>
<p><b>Ngày đặt:</b> <?= $order['created_at'] ?></p>

<h4>Sản phẩm trong đơn</h4>
<table class="table table-bordered">
  <tr>
    <th>Tên sản phẩm</th><th>Số lượng</th><th>Giá</th><th>Tạm tính</th>
  </tr>
  <?php foreach($items as $it): ?>
  <tr>
    <td><?= $it['product_name'] ?></td>
    <td><?= $it['quantity'] ?></td>
    <td><?= number_format($it['price'],0,",",".") ?> đ</td>
    <td><?= number_format($it['subtotal'],0,",",".") ?> đ</td>
  </tr>
  <?php endforeach; ?>
</table>

<p><b>Tổng cộng:</b> 
   <span class="text-danger fs-5">
     <?= number_format($order['final_amount'],0,",",".") ?> đ
   </span>
</p>

<!-- Nút hủy đơn (chỉ hiện nếu pending) -->
<?php if ($order['status'] == 'pending'): ?>
  <form method="post" class="mt-3">
    <button name="cancel" class="btn btn-danger" onclick="return confirm('Bạn có chắc chắn muốn hủy đơn này không?')">
      ❌ Hủy đơn hàng
    </button>
  </form>
<?php endif; ?>

<a href="account.php" class="btn btn-secondary mt-3">⬅ Quay lại tài khoản</a>

<?php include 'includes/footer.php'; ?>
