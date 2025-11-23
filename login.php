<?php
session_start();
include 'includes/header.php';
require_once 'config/database.php';
$db = (new Database())->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $db->prepare("SELECT * FROM customers WHERE email=?");
    $stmt->execute([$email]);
    $customer = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($customer && password_verify($password, $customer['password'])) {
        $_SESSION['customer'] = $customer;
        echo "<div class='alert alert-success'>✅ Đăng nhập thành công! Chào mừng <b>{$customer['full_name']}</b>.</div>";
        echo "<meta http-equiv='refresh' content='1;url=account.php'>";
    } else {
        echo "<div class='alert alert-danger'>❌ Email hoặc mật khẩu không đúng!</div>";
    }
}
?>

<h2>🔑 Đăng nhập</h2>
<form method="post" class="col-md-6">
  <div class="mb-3">
    <label>Email</label>
    <input type="email" name="email" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Mật khẩu</label>
    <input type="password" name="password" class="form-control" required>
  </div>
  <button class="btn btn-primary">🚪 Đăng nhập</button>
</form>

<p class="mt-3">Chưa có tài khoản? <a href="register.php">Đăng ký ngay</a></p>

<?php include 'includes/footer.php'; ?>
