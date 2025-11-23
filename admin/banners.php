<?php
require_once '../config/database.php';
$db = (new Database())->getConnection();

$stmt = $db->query("SELECT * FROM banners ORDER BY id DESC");
$banners = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Quản lý Banner</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container my-4">
  <h2>🖼️ Quản lý Banner</h2>
  <a href="banner_add.php" class="btn btn-success mb-3">➕ Thêm Banner</a>

  <table class="table table-bordered">
    <tr>
      <th>ID</th>
      <th>Ảnh</th>
      <th>Liên kết</th>
      <th>Hành động</th>
    </tr>
    <?php foreach ($banners as $b): ?>
    <tr>
      <td><?= $b['id'] ?></td>
      <td><img src="../assets/img/<?= $b['image'] ?>" width="120"></td>
      <td><?= $b['link'] ?></td>
      <td>
        <a href="banner_delete.php?id=<?= $b['id'] ?>" class="btn btn-sm btn-danger"
           onclick="return confirm('Xóa banner này?')">🗑️ Xóa</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>
</div>
</body>
</html>
