<?php
include 'includes/header.php';
require_once '../config/database.php';
$db = (new Database())->getConnection();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = $_POST['full_name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $status = isset($_POST['status']) ? 1 : 0;

    $stmt = $db->prepare("INSERT INTO customers (full_name, email, password, phone, address, city, status) 
                          VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$fullname, $email, $password, $phone, $address, $city, $status]);

    echo "<div class='alert alert-success'>✅ Thêm khách hàng thành công!</div>";
}
?>
<h2>➕ Thêm khách hàng</h2>
<form method="post">
  <div class="mb-3">
    <label>Họ tên</label>
    <input type="text" name="full_name" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Email</label>
    <input type="email" name="email" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Mật khẩu</label>
    <input type="password" name="password" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Điện thoại</label>
    <input type="text" name="phone" class="form-control">
  </div>
  <div class="mb-3">
    <label>Địa chỉ</label>
    <textarea name="address" class="form-control"></textarea>
  </div>
  <div class="mb-3">
    <label>Thành phố</label>
    <input type="text" name="city" class="form-control">
  </div>
  <div class="mb-3 form-check">
    <input type="checkbox" name="status" class="form-check-input" checked>
    <label class="form-check-label">Hoạt động</label>
  </div>
  <button class="btn btn-success">Thêm</button>
</form>
<?php include 'includes/footer.php'; ?>
