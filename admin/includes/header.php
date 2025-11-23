<?php
session_start();
if(!isset($_SESSION['admin'])) {
    header("Location: login.php"); exit;
}
$admin = $_SESSION['admin'];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Admin - Atino Shop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">Admin Panel</a>
    <div class="ms-auto">
      <span class="text-white me-3"><?= $admin['full_name'] ?></span>
      <a href="logout.php" class="btn btn-outline-light btn-sm">Đăng xuất</a>
    </div>
  </div>
</nav>
<div class="container mt-4">
