<?php
session_start();
include 'includes/header.php';
require_once 'config/database.php';
$db = (new Database())->getConnection();

$q = trim($_GET['q'] ?? '');
$products = [];

// Nếu có từ khóa thì tìm kiếm
if ($q !== '') {
    $stmt = $db->prepare("SELECT * FROM products WHERE name LIKE :name");
    $stmt->execute([':name' => "%$q%"]);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<h2>🔍 Kết quả tìm kiếm: <?= htmlspecialchars($q) ?></h2>
<div class="row">
<?php foreach($products as $p): ?>
  <div class="col-3 mb-3">
    <div class="card">
      <img src="assets/img/<?= $p['image'] ?>" class="card-img-top" style="height:200px;object-fit:cover;">
      <div class="card-body">
        <h5><?= $p['name'] ?></h5>
        <p><?= number_format($p['price'],0,",",".") ?> đ</p>
        <a href="product.php?id=<?= $p['id'] ?>" class="btn btn-primary">Xem</a>
      </div>
    </div>
  </div>
<?php endforeach; ?>
</div>
<?php include 'includes/footer.php'; ?>
