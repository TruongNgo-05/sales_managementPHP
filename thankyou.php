<?php
session_start();
include 'includes/header.php';
$orderId = $_GET['order_id'] ?? 0;
?>
<div class="text-center my-5">
  <h2>🎉 Cảm ơn bạn đã đặt hàng!</h2>
  <p>Mã đơn hàng của bạn là: <b>#<?= htmlspecialchars($orderId) ?></b></p>
  <p>Chúng tôi sẽ liên hệ để xác nhận đơn hàng trong thời gian sớm nhất.</p>
  <a href="index.php" class="btn btn-primary mt-3">⬅ Tiếp tục mua sắm</a>
</div>
<?php include 'includes/footer.php'; ?>
