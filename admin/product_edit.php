<?php
session_start();
require_once '../config/database.php';
$db = (new Database())->getConnection();

$id = $_GET['id'] ?? 0;
$stmt = $db->prepare("SELECT * FROM products WHERE id=?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) die("❌ Sản phẩm không tồn tại!");

$cats = $db->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = $_POST['name'];
    $price = $_POST['price'];
    $desc  = $_POST['description'];
    $cat   = $_POST['category_id'];
    $status= $_POST['status'];

    $image = $product['image'];
    if (!empty($_FILES['image']['name'])) {
        $image = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "../assets/img/" . $image);
    }

    $stmt = $db->prepare("UPDATE products SET name=?, price=?, description=?, category_id=?, image=?, status=? WHERE id=?");
    $stmt->execute([$name, $price, $desc, $cat, $image, $status, $id]);

    header("Location: products.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Sửa sản phẩm</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container my-4">
  <h2>✏️ Sửa sản phẩm</h2>
  <form method="post" enctype="multipart/form-data" class="col-md-6">
    <div class="mb-3">
      <label>Tên sản phẩm</label>
      <input type="text" name="name" class="form-control" value="<?= $product['name'] ?>" required>
    </div>
    <div class="mb-3">
      <label>Giá</label>
      <input type="number" name="price" class="form-control" value="<?= $product['price'] ?>" required>
    </div>
    <div class="mb-3">
      <label>Mô tả</label>
      <textarea name="description" class="form-control" rows="3"><?= $product['description'] ?></textarea>
    </div>
    <div class="mb-3">
      <label>Danh mục</label>
      <select name="category_id" class="form-control">
        <?php foreach ($cats as $c): ?>
          <option value="<?= $c['id'] ?>" <?= $c['id']==$product['category_id']?'selected':'' ?>>
            <?= $c['name'] ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="mb-3">
      <label>Ảnh sản phẩm</label><br>
      <img src="../assets/img/<?= $product['image'] ?>" width="100" class="mb-2"><br>
      <input type="file" name="image" class="form-control">
    </div>
    <div class="mb-3">
      <label>Trạng thái</label>
      <select name="status" class="form-control">
        <option value="1" <?= $product['status']?'selected':'' ?>>Hiển thị</option>
        <option value="0" <?= !$product['status']?'selected':'' ?>>Ẩn</option>
      </select>
    </div>
    <button class="btn btn-warning">Cập nhật</button>
    <a href="products.php" class="btn btn-secondary">Hủy</a>
  </form>
</div>
</body>
</html>


