<?php
session_start();
include 'includes/header.php';
require_once 'config/database.php';
$db = (new Database())->getConnection();

// Lấy banner (banners.active = 1)
$banners = $db->query("SELECT * FROM banners WHERE status=1 ORDER BY position ASC")->fetchAll(PDO::FETCH_ASSOC);

// Lấy sản phẩm nổi bật (ví dụ status=1 và sort theo lượt xem)
$featured = $db->query("SELECT * FROM products WHERE status=1 ORDER BY id DESC LIMIT 8")->fetchAll(PDO::FETCH_ASSOC);

// Lấy sản phẩm mới nhất
$newProducts = $db->query("SELECT * FROM products WHERE status=1 ORDER BY created_at DESC LIMIT 8")->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Banner Slider -->


<div id="mainCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
  <div class="carousel-inner">
    <?php $i=0; foreach($banners as $b): ?>
      <div class="carousel-item <?= $i==0?'active':'' ?>">
        <img src="assets/img/<?= $b['image'] ?>" class="d-block w-100" style="height:400px;object-fit:cover;">
        <?php if($b['title']): ?>
          <div class="carousel-caption d-none d-md-block">
            <h5><?= $b['title'] ?></h5>
            <?php if($b['link']): ?>
              <a href="<?= $b['link'] ?>" class="btn btn-warning">Xem ngay</a>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>
    <?php $i++; endforeach; ?>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>

<!-- Sản phẩm nổi bật -->
<h2 class="mb-3">🔥 Sản phẩm nổi bật</h2>
<div class="row">
<?php foreach($featured as $p): ?>
  <div class="col-md-3 mb-4">
    <div class="card h-100">
      <img src="assets/img/<?= $p['image'] ?>" class="card-img-top" style="height:250px;object-fit:cover;">
      <div class="card-body">
        <h5 class="card-title"><?= $p['name'] ?></h5>
        <p class="text-danger fw-bold"><?= number_format($p['price'],0,",",".") ?> đ</p>
        <a href="product.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-primary">Xem chi tiết</a>
      </div>
    </div>
  </div>
<?php endforeach; ?>
</div>

<!-- Sản phẩm mới -->
<h2 class="mb-3 mt-5">🆕 Sản phẩm mới</h2>
<div class="row">
<?php foreach($newProducts as $p): ?>
  <div class="col-md-3 mb-4">
    <div class="card h-100">
      <img src="assets/img/<?= $p['image'] ?>" class="card-img-top" style="height:250px;object-fit:cover;">
      <div class="card-body">
        <h5 class="card-title"><?= $p['name'] ?></h5>
        <p class="text-danger fw-bold"><?= number_format($p['price'],0,",",".") ?> đ</p>
        <a href="product.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-primary">Xem chi tiết</a>
      </div>
    </div>
  </div>
<?php endforeach; ?>
</div>
<?php include 'includes/footer.php'; ?>
