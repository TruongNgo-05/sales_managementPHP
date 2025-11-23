<?php
include 'includes/header.php';
require_once '../config/database.php';
$db = (new Database())->getConnection();

$id = $_GET['id'] ?? 0;
$stmt = $db->prepare("SELECT * FROM orders WHERE id=?");
$stmt->execute([$id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    echo "<div class='alert alert-danger'>❌ Đơn hàng không tồn tại!</div>";
    include 'includes/footer.php'; exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $status = $_POST['status'];
    $payment_status = $_POST['payment_status'];

    $stmt = $db->prepare("UPDATE orders SET status=?, payment_status=? WHERE id=?");
    $stmt->execute([$status, $payment_status, $id]);

    echo "<div class='alert alert-success'>✅ Cập nhật đơn hàng thành công!</div>";
    $stmt = $db->prepare("SELECT * FROM orders WHERE id=?");
    $stmt->execute([$id]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<h2>✏️ Sửa đơn hàng #<?= $order['order_code'] ?></h2>
<form method="post">
  <div class="mb-3">
    <label>Trạng thái đơn hàng</label>
    <select name="status" class="form-control">
      <?php 
      $statuses = ['pending','confirmed','processing','shipping','completed','cancelled'];
      foreach($statuses as $s): ?>
        <option value="<?= $s ?>" <?= $order['status']==$s ? 'selected':'' ?>><?= ucfirst($s) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="mb-3">
    <label>Trạng thái thanh toán</label>
    <select name="payment_status" class="form-control">
      <option value="unpaid" <?= $order['payment_status']=='unpaid'?'selected':'' ?>>Chưa thanh toán</option>
      <option value="paid" <?= $order['payment_status']=='paid'?'selected':'' ?>>Đã thanh toán</option>
      <option value="refunded" <?= $order['payment_status']=='refunded'?'selected':'' ?>>Hoàn tiền</option>
    </select>
  </div>
  <button class="btn btn-primary">Cập nhật</button>
</form>
<?php include 'includes/footer.php'; ?>
