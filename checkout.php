<?php
session_start();
include 'includes/header.php';
require_once 'config/database.php';
$db = (new Database())->getConnection();

// ⚠️ Kiểm tra đăng nhập
if (!isset($_SESSION['customer'])) {
    echo "<div class='alert alert-warning'>⚠️ Vui lòng <a href='login.php'>đăng nhập</a> trước khi đặt hàng.</div>";
    include 'includes/footer.php';
    exit;
}

// ⚠️ Kiểm tra giỏ hàng
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<div class='alert alert-info'>🛒 Giỏ hàng trống. <a href='index.php'>Mua sắm ngay</a></div>";
    include 'includes/footer.php';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']);
    $phone   = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $note    = trim($_POST['note']);
    $customerId = $_SESSION['customer']['id']; // ✅ Lấy ID khách hàng đăng nhập

    if ($name && $phone && $address) {
        try {
            $db->beginTransaction();

            // Tính tổng tiền
            $total = 0;
            foreach ($_SESSION['cart'] as $item) {
                $total += $item['price'] * $item['qty'];
            }

           // ✅ Thêm đơn hàng (có customer_id)
// ✅ Tạo mã đơn hàng duy nhất
$orderCode = 'ORD' . time() . rand(100, 999);

$stmt = $db->prepare("INSERT INTO orders 
    (order_code, customer_id, customer_name, customer_phone, shipping_address, note, final_amount, status, created_at) 
    VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', NOW())");

$stmt->execute([$orderCode, $customerId, $name, $phone, $address, $note, $total]);
$orderId = $db->lastInsertId();


            // ✅ Thêm chi tiết đơn hàng
            $stmt = $db->prepare("INSERT INTO order_items 
                (order_id, product_id, product_name, price, quantity, subtotal) 
                VALUES (?, ?, ?, ?, ?, ?)");
            foreach ($_SESSION['cart'] as $item) {
                $subtotal = $item['price'] * $item['qty'];
                $stmt->execute([
                    $orderId,
                    $item['id'],
                    $item['name'],
                    $item['price'],
                    $item['qty'],
                    $subtotal
                ]);
            }

            $db->commit();

            // ✅ Xóa giỏ hàng
            unset($_SESSION['cart']);

            // ✅ Chuyển đến trang cảm ơn
            header("Location: thankyou.php?order_id=$orderId");
            exit;

        } catch (Exception $e) {
            $db->rollBack();
            echo "<div class='alert alert-danger'>❌ Lỗi khi đặt hàng: " . $e->getMessage() . "</div>";
        }
    } else {
        echo "<div class='alert alert-warning'>⚠️ Vui lòng nhập đầy đủ thông tin!</div>";
    }
}
?>

<h2>💳 Thanh toán</h2>
<form method="post">
  <div class="mb-3">
    <label>Họ và tên *</label>
    <input type="text" name="name" class="form-control" 
           value="<?= htmlspecialchars($_SESSION['customer']['full_name']) ?>" required>
  </div>
  <div class="mb-3">
    <label>Số điện thoại *</label>
    <input type="text" name="phone" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Địa chỉ giao hàng *</label>
    <textarea name="address" class="form-control" rows="3" required></textarea>
  </div>
  <div class="mb-3">
    <label>Ghi chú</label>
    <textarea name="note" class="form-control" rows="2"></textarea>
  </div>
  <p class="fw-bold">Tổng tiền: 
    <span class="text-danger fs-5">
      <?= number_format(array_sum(array_map(fn($i)=>$i['price']*$i['qty'], $_SESSION['cart'])),0,",",".") ?> đ
    </span>
  </p>
  <button class="btn btn-success btn-lg">✅ Đặt hàng</button>
</form>

<?php include 'includes/footer.php'; ?>
