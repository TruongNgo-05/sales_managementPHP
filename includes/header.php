<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>ATINO Shop</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<script src="assets/js/script.js" defer></script>


</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">ATINO Shop </a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto">
        <?php
// Lấy danh mục để hiển thị trên menu
require_once 'config/database.php';
$db = (new Database())->getConnection();
$cats = $db->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
?>
<li class="nav-item dropdown">
  <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Danh mục</a>
  <ul class="dropdown-menu">
    <?php foreach($cats as $c): ?>
      <li><a class="dropdown-item" href="category.php?id=<?= $c['id'] ?>"><?= $c['name'] ?></a></li>
    <?php endforeach; ?>
  </ul>
</li>

        <li class="nav-item"><a class="nav-link" href="index.php">Trang chủ</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">Giới thiệu</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Liên hệ</a></li>
        <li class="nav-item"><a class="nav-link" href="cart.php">Giỏ hàng 🛒</a></li>
      </ul>
      <form class="d-flex" action="search.php" method="get">
        <input class="form-control me-2" type="search" name="q" placeholder="Tìm sản phẩm...">
        <button class="btn btn-outline-light">Tìm</button>
      </form>
      <ul class="navbar-nav ms-3">
  <?php if(isset($_SESSION['customer'])): ?>
    <li class="nav-item"><a class="nav-link" href="account.php">👤 <?= $_SESSION['customer']['full_name'] ?></a></li>
    <li class="nav-item"><a class="nav-link" href="logout.php">🚪 Đăng xuất</a></li>
  <?php else: ?>
    <li class="nav-item"><a class="nav-link" href="login.php">Đăng nhập</a></li>
    <li class="nav-item"><a class="nav-link" href="register.php">Đăng ký</a></li>
  <?php endif; ?>
  <!-- Nút Dark Mode -->
  <li class="nav-item">
    <button id="darkToggle" class="btn btn-sm btn-outline-light ms-2">🌙 Dark</button>
  </li>
</ul>

    </div>
  </div>
</nav>
<div class="container mt-4">
