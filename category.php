<?php
session_start();
include 'includes/header.php';
require_once 'config/database.php';
$db = (new Database())->getConnection();

$id = $_GET['id'] ?? 0;

// Lấy thông tin danh mục
$stmt = $db->prepare("SELECT * FROM categories WHERE id=?");
$stmt->execute([$id]);
$category = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$category) {
    echo "<div class='alert alert-danger'>❌ Danh mục không tồn tại!</div>";
    include 'includes/footer.php'; exit;
}

// Lấy sản phẩm thuộc danh mục
$stmt = $db->prepare("SELECT * FROM products WHERE category_id=? ORDER BY id DESC");
$stmt->execute([$id]);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<h2>📂 Danh mục: <?= $category['name'] ?></h2>

<div class="row">
<?php foreach($products as $p): ?>
  <div class="col-md-3 mb-4">
    <div class="card h-100">
      <img src="assets/img/<?= $p['image'] ?>" class="card-img-top" style="height:200px;object-fit:cover;">
      <div class="card-body">
        <h5 class="card-title"><?= $p['name'] ?></h5>
        <p class="card-text text-danger fw-bold"><?= number_format($p['price'],0,",",".") ?> đ</p>
        <a href="product.php?id=<?= $p['id'] ?>" class="btn btn-primary btn-sm">Xem chi tiết</a>
      </div>
    </div>
  </div>
<?php endforeach; ?>

<?php if(empty($products)): ?>
  <p class="text-muted">Không có sản phẩm nào trong danh mục này.</p>
<?php endif; ?>
</div>
<?php include 'includes/footer.php'; ?>
