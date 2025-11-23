<?php
session_start();
require_once '../config/database.php';
$db = (new Database())->getConnection();

$id = $_GET['id'] ?? 0;
$stmt = $db->prepare("SELECT * FROM categories WHERE id=?");
$stmt->execute([$id]);
$category = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$category) die("❌ Danh mục không tồn tại!");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $desc = $_POST['description'];

    $stmt = $db->prepare("UPDATE categories SET name=?, description=? WHERE id=?");
    $stmt->execute([$name, $desc, $id]);

    header("Location: categories.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Sửa danh mục</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container my-4">
  <h2>✏️ Sửa danh mục</h2>
  <form method="post" class="col-md-6">
    <div class="mb-3">
      <label>Tên danh mục</label>
      <input type="text" name="name" class="form-control" value="<?= $category['name'] ?>" required>
    </div>
    <div class="mb-3">
      <label>Mô tả</label>
      <textarea name="description" class="form-control" rows="3"><?= $category['description'] ?></textarea>
    </div>
    <button class="btn btn-warning">Cập nhật</button>
    <a href="categories.php" class="btn btn-secondary">Hủy</a>
  </form>
</div>
</body>
</html>

