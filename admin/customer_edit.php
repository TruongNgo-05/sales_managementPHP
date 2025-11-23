<?php
include 'includes/header.php';
require_once '../config/database.php';
$db = (new Database())->getConnection();

$id = $_GET['id'] ?? 0;
$stmt = $db->prepare("SELECT * FROM customers WHERE id=?");
$stmt->execute([$id]);
$customer = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$customer) {
    echo "<div class='alert alert-danger'>❌ Khách hàng không tồn tại!</div>";
    include 'includes/footer.php'; exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $status = isset($_POST['status']) ? 1 : 0;

    // Nếu có đổi mật khẩu
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
        $stmt = $db->prepare("UPDATE customers SET full_name=?, email=?, password=?, phone=?, address=?, city=?, status=? WHERE id=?");
        $stmt->execute([$fullname, $email, $password, $phone, $address, $city, $status, $id]);
    } else {
        $stmt = $db->prepare("UPDATE customers SET full_name=?, email=?, phone=?, address=?, city=?, status=? WHERE id=?");
        $stmt->execute([$fullname, $email, $phone, $address, $city, $status, $id]);
    }

    echo "<div class='alert alert-success'>✅ Cập nhật khách hàng thành công!</div>";
    $stmt = $db->prepare("SELECT * FROM customers WHERE id=?");
    $stmt->execute([$id]);
    $customer = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<h2>✏️ Sửa khách hàng</h2>
<form method="post">
  <div class="mb-3">
    <label>Họ tên</label>
    <input type="text" name="full_name" value="<?= $customer['full_name'] ?>" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Email</label>
    <input type="email" name="email" value="<?= $customer['email'] ?>" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Mật khẩu (để trống nếu không đổi)</label>
    <input type="password" name="password" class="form-control">
  </div>
  <div class="mb-3">
    <label>Điện thoại</label>
    <input type="text" name="phone" value="<?= $customer['phone'] ?>" class="form-control">
  </div>
  <div class="mb-3">
    <label>Địa chỉ</label>
    <textarea name="address" class="form-control"><?= $customer['address'] ?></textarea>
  </div>
  <div class="mb-3">
    <label>Thành phố</label>
    <input type="text" name="city" value="<?= $customer['city'] ?>" class="form-control">
  </div>
  <div class="mb-3 form-check">
    <input type="checkbox" name="status" class="form-check-input" <?= $customer['status'] ? 'checked':'' ?>>
    <label class="form-check-label">Hoạt động</label>
  </div>
  <button class="btn btn-primary">Cập nhật</button>
</form>
<?php include 'includes/footer.php'; ?>
