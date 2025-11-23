<?php
include 'includes/header.php';
require_once '../config/database.php';
$db = (new Database())->getConnection();

$customers = $db->query("SELECT * FROM customers ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<h2>👥 Quản lý khách hàng</h2>
<a href="customer_add.php" class="btn btn-success mb-3">+ Thêm khách hàng</a>
<table class="table table-bordered">
  <tr>
    <th>ID</th><th>Họ tên</th><th>Email</th><th>Điện thoại</th><th>Thành phố</th><th>Trạng thái</th><th>Hành động</th>
  </tr>
  <?php foreach($customers as $c): ?>
  <tr>
    <td><?= $c['id'] ?></td>
    <td><?= $c['full_name'] ?></td>
    <td><?= $c['email'] ?></td>
    <td><?= $c['phone'] ?></td>
    <td><?= $c['city'] ?></td>
    <td><?= $c['status'] ? '✅ Hoạt động' : '❌ Khóa' ?></td>
    <td>
      <a href="customer_edit.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-warning">Sửa</a>
      <a href="customer_delete.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Xóa khách hàng này?')">Xóa</a>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
<?php include 'includes/footer.php'; ?>
