<?php
session_start();
require_once '../config/database.php';
$db = (new Database())->getConnection();

$stmt = $db->query("SELECT * FROM categories ORDER BY id DESC");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Quản lý danh mục - Admin</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container my-4">
  <h2>📂 Quản lý danh mục</h2>
  <a href="category_add.php" class="btn btn-success mb-3">➕ Thêm danh mục</a>

  <table class="table table-bordered">
    <tr>
      <th>ID</th>
      <th>Tên danh mục</th>
      <th>Mô tả</th>
      <th>Hành động</th>
    </tr>
    <?php foreach ($categories as $c): ?>
    <tr>
      <td><?= $c['id'] ?></td>
      <td><?= $c['name'] ?></td>
      <td><?= $c['description'] ?></td>
      <td>
        <a href="category_edit.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-warning">✏️ Sửa</a>
        <a href="category_delete.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-danger"
           onclick="return confirm('Bạn chắc chắn muốn xóa danh mục này?')">🗑️ Xóa</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>
</div>
</body>
</html>
