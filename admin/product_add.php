<?php
session_start();
require_once '../config/database.php';
$db = (new Database())->getConnection();

// Lấy danh mục
$cats = $db->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = $_POST['name'];
    $price = $_POST['price'];
    $desc  = $_POST['description'];
    $cat   = $_POST['category_id'];
    $status= $_POST['status'];

    // Upload ảnh
    $image = "";
    if (!empty($_FILES['image']['name'])) {
        $image = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "../assets/img/" . $image);
    }

    $stmt = $db->prepare("INSERT INTO products (name, price, description, category_id, image, status, created_at) 
                          VALUES (?, ?, ?, ?, ?, ?, NOW())");
    $stmt->execute([$name, $price, $desc, $cat, $image, $status]);

    header("Location: products.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Thêm sản phẩm</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container my-4">
  <h2>➕ Thêm sản phẩm</h2>
  <form method="post" enctype="multipart/form-data" class="col-md-6">
    <div class="mb-3">
      <label>Tên sản phẩm</label>
      <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Giá</label>
      <input type="number" name="price" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Mô tả</label>
      <textarea name="description" class="form-control" rows="3"></textarea>
    </div>
    <div class="mb-3">
      <label>Danh mục</label>
      <select name="category_id" class="form-control">
        <?php foreach ($cats as $c): ?>
          <option value="<?= $c['id'] ?>"><?= $c['name'] ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="mb-3">
      <label>Ảnh sản phẩm</label>
      <input type="file" name="image" class="form-control">
    </div>
    <div class="mb-3">
      <label>Trạng thái</label>
      <select name="status" class="form-control">
        <option value="1">Hiển thị</option>
        <option value="0">Ẩn</option>
      </select>
    </div>
    <button class="btn btn-success">Lưu</button>
    <a href="products.php" class="btn btn-secondary">Hủy</a>
  </form>
</div>
</body>
</html>
