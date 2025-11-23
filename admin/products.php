<?php
session_start();
require_once '../config/database.php';
$db = (new Database())->getConnection();

// Lấy danh sách sản phẩm + danh mục
$stmt = $db->query("SELECT p.*, c.name AS category_name 
                    FROM products p 
                    LEFT JOIN categories c ON p.category_id = c.id 
                    ORDER BY p.id DESC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Quản lý sản phẩm - Admin</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container my-4">
  <h2>👕 Quản lý sản phẩm</h2>
  <a href="product_add.php" class="btn btn-success mb-3">➕ Thêm sản phẩm</a>

  <table class="table table-bordered">
    <tr>
      <th>ID</th>
      <th>Ảnh</th>
      <th>Tên sản phẩm</th>
      <th>Danh mục</th>
      <th>Giá</th>
      <th>Trạng thái</th>
      <th>Hành động</th>
    </tr>
    <?php foreach ($products as $p): ?>
    <tr>
      <td><?= $p['id'] ?></td>
      <td><img src="../assets/img/<?= $p['image'] ?>" width="60"></td>
      <td><?= $p['name'] ?></td>
      <td><?= $p['category_name'] ?></td>
      <td><?= number_format($p['price'],0,",",".") ?> đ</td>
      <td><?= $p['status'] ? "Hiển thị" : "Ẩn" ?></td>
      <td>
        <a href="product_edit.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-warning">✏️ Sửa</a>
        <a href="product_delete.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-danger"
           onclick="return confirm('Bạn chắc chắn muốn xóa sản phẩm này?')">🗑️ Xóa</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>
</div>
</body>
</html>


