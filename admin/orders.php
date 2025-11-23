<?php
session_start();
require_once '../config/database.php';
$db = (new Database())->getConnection();

// (Giả sử bạn đã có session cho admin, ở đây mình chưa kiểm tra login admin)

// Xử lý cập nhật trạng thái
if (isset($_GET['action'], $_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];

    $statusList = ['pending', 'confirmed', 'processing', 'shipping', 'completed', 'cancelled'];
    if (in_array($action, $statusList)) {
        $stmt = $db->prepare("UPDATE orders SET status=? WHERE id=?");
        $stmt->execute([$action, $id]);
        echo "<div class='alert alert-success'>✅ Đã cập nhật trạng thái đơn hàng!</div>";
    }
}

// Lấy tất cả đơn hàng
$stmt = $db->query("SELECT * FROM orders ORDER BY created_at DESC");
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Quản lý đơn hàng - Admin</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container my-4">
  <h2>📦 Quản lý đơn hàng</h2>

  <table class="table table-bordered">
    <tr>
      <th>ID</th>
      <th>Khách hàng</th>
      <th>Điện thoại</th>
      <th>Địa chỉ</th>
      <th>Tổng tiền</th>
      <th>Trạng thái</th>
      <th>Ngày đặt</th>
      <th>Hành động</th>
    </tr>
    <?php foreach ($orders as $o): ?>
    <tr>
      <td>#<?= $o['id'] ?></td>
      <td><?= $o['customer_name'] ?></td>
      <td><?= $o['customer_phone'] ?></td>
      <td><?= $o['shipping_address'] ?></td>
      <td><?= number_format($o['final_amount'],0,",",".") ?> đ</td>
      <td>
        <span class="badge bg-<?= 
            $o['status']=='pending'?'warning':
            ($o['status']=='cancelled'?'danger':
            ($o['status']=='completed'?'success':'info')) ?>">
          <?= $o['status'] ?>
        </span>
      </td>
      <td><?= $o['created_at'] ?></td>
      <td>
        <a href="order_detail.php?id=<?= $o['id'] ?>" class="btn btn-sm btn-primary">Xem</a>
        <!-- Các nút cập nhật trạng thái -->
        <?php if ($o['status'] == 'pending'): ?>
          <a href="?action=confirmed&id=<?= $o['id'] ?>" class="btn btn-sm btn-success">Xác nhận</a>
          <a href="?action=cancelled&id=<?= $o['id'] ?>" class="btn btn-sm btn-danger">Hủy</a>
        <?php elseif ($o['status'] == 'confirmed'): ?>
          <a href="?action=processing&id=<?= $o['id'] ?>" class="btn btn-sm btn-warning">Đang xử lý</a>
        <?php elseif ($o['status'] == 'processing'): ?>
          <a href="?action=shipping&id=<?= $o['id'] ?>" class="btn btn-sm btn-info">Giao hàng</a>
        <?php elseif ($o['status'] == 'shipping'): ?>
          <a href="?action=completed&id=<?= $o['id'] ?>" class="btn btn-sm btn-success">Hoàn thành</a>
        <?php endif; ?>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>
</div>
</body>
</html>

