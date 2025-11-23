<?php
session_start();
include 'includes/header.php';
?>
<h2>📞 Liên hệ với chúng tôi</h2>
<p>Nếu bạn có câu hỏi hoặc góp ý, vui lòng điền vào form dưới đây:</p>

<form method="post">
  <div class="mb-3">
    <label>Họ tên</label>
    <input type="text" name="name" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Email</label>
    <input type="email" name="email" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Nội dung</label>
    <textarea name="message" class="form-control" rows="4" required></textarea>
  </div>
  <button class="btn btn-success">Gửi</button>
</form>

<p class="mt-4"><b>Địa chỉ:</b> 123 Đường ABC, Hà Nội</p>
<p><b>Điện thoại:</b> 0123 456 789</p>
<p><b>Email:</b> support@atino-shop.com</p>
<?php include 'includes/footer.php'; ?>
