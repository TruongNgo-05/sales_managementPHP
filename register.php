<?php
session_start();
include 'includes/header.php';
require_once 'config/database.php';
$db = (new Database())->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    if ($name && $email && $phone && $_POST['password']) {
        // Kiểm tra email đã tồn tại chưa
        $stmt = $db->prepare("SELECT * FROM customers WHERE email=?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            echo "<div class='alert alert-warning'>⚠️ Email này đã được sử dụng!</div>";
        } else {
            $stmt = $db->prepare("INSERT INTO customers (full_name,email,phone,password,created_at) VALUES (?,?,?,?,NOW())");
            $stmt->execute([$name, $email, $phone, $password]);

            echo "<div class='alert alert-success'>✅ Đăng ký thành công! Hãy đăng nhập.</div>";
        }
    } else {
        echo "<div class='alert alert-danger'>❌ Vui lòng nhập đầy đủ thông tin!</div>";
    }
}
?>

<h2>📝 Đăng ký tài khoản</h2>
<form method="post" class="col-md-6">
  <div class="mb-3">
    <label>Họ và tên</label>
    <input type="text" name="name" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Email</label>
    <input type="email" name="email" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Số điện thoại</label>
    <input type="text" name="phone" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Mật khẩu</label>
    <input type="password" name="password" class="form-control" required>
  </div>
  <button class="btn btn-success">✅ Đăng ký</button>
</form>

<p class="mt-3">Đã có tài khoản? <a href="login.php">Đăng nhập</a></p>

<?php include 'includes/footer.php'; ?>
