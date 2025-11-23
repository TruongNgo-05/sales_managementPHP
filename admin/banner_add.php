<?php
require_once '../config/database.php';
$db = (new Database())->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $link = $_POST['link'];
    $image = "";

    if (!empty($_FILES['image']['name'])) {
        $image = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "../assets/img/" . $image);
    }

    $stmt = $db->prepare("INSERT INTO banners (image, link) VALUES (?, ?)");
    $stmt->execute([$image, $link]);

    header("Location: banners.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Thêm Banner</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container my-4">
  <h2>➕ Thêm Banner</h2>
  <form method="post" enctype="multipart/form-data" class="col-md-6">
    <div class="mb-3">
      <label>Ảnh Banner</label>
      <input type="file" name="image" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Liên kết</label>
      <input type="text" name="link" class="form-control">
    </div>
    <button class="btn btn-success">Lưu</button>
    <a href="banners.php" class="btn btn-secondary">Hủy</a>
  </form>
</div>
</body>
</html>
