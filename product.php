<?php
session_start();
include 'includes/header.php';
require_once 'config/database.php';
$db = (new Database())->getConnection();

$id = $_GET['id'] ?? 0;

// Lấy thông tin sản phẩm
$stmt = $db->prepare("SELECT * FROM products WHERE id=? AND status=1");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    echo "<div class='alert alert-danger'>❌ Sản phẩm không tồn tại!</div>";
    include 'includes/footer.php';
    exit;
}

// Nếu người dùng thêm giỏ hàng
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $qty = intval($_POST['qty'] ?? 1);
    if ($qty < 1) $qty = 1;

    // Giỏ hàng dùng session
    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

    $pid = $product['id'];
    if (isset($_SESSION['cart'][$pid])) {
        $_SESSION['cart'][$pid]['qty'] += $qty;
    } else {
        $_SESSION['cart'][$pid] = [
            'id' => $product['id'],
            'name' => $product['name'],
            'price' => $product['price'],
            'image' => $product['image'],
            'qty' => $qty
        ];
    }
    echo "<div class='alert alert-success'>✅ Đã thêm {$qty} sản phẩm vào giỏ hàng!</div>";
}
?>

<div class="row">
  <div class="col-md-5">
    <img src="assets/img/<?= $product['image'] ?>" class="img-fluid rounded" alt="<?= $product['name'] ?>">
  </div>
  <div class="col-md-7">
    <h2><?= $product['name'] ?></h2>
    <p class="text-danger fw-bold fs-4"><?= number_format($product['price'],0,",",".") ?> đ</p>
    <p><?= nl2br($product['description']) ?></p>

    <form method="post" class="mt-3">
      <div class="mb-3">
        <label>Số lượng</label>
        <input type="number" name="qty" value="1" min="1" class="form-control" style="width:100px;">
      </div>
     <?php // Lấy danh sách size và màu từ DB
$sizes = $db->query("SELECT * FROM sizes ORDER BY sort_order ASC")->fetchAll(PDO::FETCH_ASSOC);
$colors = $db->query("SELECT * FROM colors ORDER BY sort_order ASC")->fetchAll(PDO::FETCH_ASSOC);
?>
      <div class="mb-3">
    <label>Size</label>
    <select name="size" class="form-control" style="width:150px;" required>
      <option value="">-- Chọn size --</option>
      <?php foreach($sizes as $s): ?>
        <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="mb-3">
    <label>Màu</label>
    <select name="color" class="form-control" style="width:150px;" required>
      <option value="">-- Chọn màu --</option>
      <?php foreach($colors as $c): ?>
        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>

      <button class="btn btn-success btn-lg" type="submit">🛒 Thêm vào giỏ hàng</button>
    </form>
  </div>
</div>




</form>

<hr>

<!-- Sản phẩm liên quan -->
<h3 class="mt-4">✨ Sản phẩm liên quan</h3>
<div class="row">
<?php
$stmt = $db->prepare("SELECT * FROM products WHERE category_id=? AND id!=? LIMIT 4");
$stmt->execute([$product['category_id'], $product['id']]);
$related = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($related as $p): ?>
  <div class="col-md-3 mb-4">
    <div class="card h-100">
      <img src="assets/img/<?= $p['image'] ?>" class="card-img-top" style="height:180px;object-fit:cover;">
      <div class="card-body">
        <h6><?= $p['name'] ?></h6>
        <p class="text-danger fw-bold"><?= number_format($p['price'],0,",",".") ?> đ</p>
        <a href="product.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-primary">Xem</a>
      </div>
    </div>
  </div>
<?php endforeach; ?>
</div>

<?php include 'includes/footer.php'; ?>

