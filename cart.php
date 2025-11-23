<?php
session_start();
require_once 'config/database.php';
include 'includes/header.php';

// Nếu giỏ hàng chưa có thì khởi tạo
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// ================== XỬ LÝ THÊM SẢN PHẨM VÀO GIỎ ==================
if (isset($_GET['action']) && $_GET['action'] === 'add') {
    $id  = intval($_GET['id'] ?? 0);
    $qty = isset($_POST['qty']) ? intval($_POST['qty']) : 1;

    if ($id > 0) {
        $db = (new Database())->getConnection();
        $stmt = $db->prepare("SELECT * FROM products WHERE id=?");
        $stmt->execute([$id]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($product) {
            // Nếu đã có trong giỏ → cộng dồn số lượng
            if (isset($_SESSION['cart'][$id])) {
                $_SESSION['cart'][$id]['qty'] += $qty;
            } else {
                $_SESSION['cart'][$id] = [
                    'id'    => $product['id'],
                    'name'  => $product['name'],
                    'price' => $product['price'],
                    'image' => $product['image'],
                    'qty'   => $qty
                ];
            }
        }
    }
    header("Location: cart.php");
    exit;
}

// ================== XỬ LÝ CẬP NHẬT GIỎ HÀNG ==================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['qty'])) {
    foreach ($_POST['qty'] as $id => $qty) {
        $qty = intval($qty);
        if ($qty <= 0) {
            unset($_SESSION['cart'][$id]); // xoá nếu số lượng <=0
        } else {
            $_SESSION['cart'][$id]['qty'] = $qty;
        }
    }
    echo "<div class='alert alert-success'>✅ Giỏ hàng đã được cập nhật!</div>";
}

// Nếu giỏ hàng trống
if (empty($_SESSION['cart'])) {
    echo "<div class='alert alert-info'>🛒 Giỏ hàng trống. <a href='index.php'>Mua sắm ngay</a></div>";
    include 'includes/footer.php';
    exit;
}
?>

<h2>🛒 Giỏ hàng của bạn</h2>
<form method="post">
<table class="table table-bordered">
  <tr>
    <th>Ảnh</th>
    <th>Sản phẩm</th>
    <th>Giá</th>
    <th>Số lượng</th>
    <th>Tạm tính</th>
  </tr>
  <?php 
  $total = 0;
  foreach ($_SESSION['cart'] as $item): 
    $subtotal = $item['price'] * $item['qty'];
    $total += $subtotal;
  ?>
  <tr>
    <td><img src="assets/img/<?= $item['image'] ?>" width="70"></td>
    <td><?= htmlspecialchars($item['name']) ?></td>
    <td><?= number_format($item['price'],0,",",".") ?> đ</td>
    <td>
      <input type="number" name="qty[<?= $item['id'] ?>]" 
             value="<?= $item['qty'] ?>" min="0" 
             class="form-control" style="width:80px">
    </td>
    <td><?= number_format($subtotal,0,",",".") ?> đ</td>
  </tr>
  <?php endforeach; ?>
</table>

<p class="text-end fw-bold">Tổng cộng: 
  <span class="text-danger fs-5"><?= number_format($total,0,",",".") ?> đ</span>
</p>

<div class="d-flex justify-content-between">
  <a href="index.php" class="btn btn-secondary">⬅ Tiếp tục mua sắm</a>
  <div>
    <button type="submit" class="btn btn-warning">🔄 Cập nhật giỏ hàng</button>
    <a href="checkout.php" class="btn btn-success">💳 Thanh toán</a>
  </div>
</div>
</form>

<?php include 'includes/footer.php'; ?>

