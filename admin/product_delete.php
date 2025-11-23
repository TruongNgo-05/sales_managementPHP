<?php
include 'includes/header.php';
require_once '../config/database.php';
$db = (new Database())->getConnection();

$id = $_GET['id'] ?? 0;

// Lấy sản phẩm
$stmt = $db->prepare("SELECT * FROM products WHERE id=?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    echo "<div class='alert alert-danger'>❌ Sản phẩm không tồn tại!</div>";
    include 'includes/footer.php'; exit;
}

// Xóa ảnh chính nếu có
if (!empty($product['image']) && file_exists("../assets/img/" . $product['image'])) {
    unlink("../assets/img/" . $product['image']);
}

// Xóa ảnh phụ (bảng product_images)
$stmt = $db->prepare("SELECT * FROM product_images WHERE product_id=?");
$stmt->execute([$id]);
$images = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($images as $img) {
    if (!empty($img['image_url']) && file_exists("../assets/img/" . $img['image_url'])) {
        unlink("../assets/img/" . $img['image_url']);
    }
}
$db->prepare("DELETE FROM product_images WHERE product_id=?")->execute([$id]);

// Xóa biến thể sản phẩm
$db->prepare("DELETE FROM product_variants WHERE product_id=?")->execute([$id]);

// Cuối cùng xóa sản phẩm
$db->prepare("DELETE FROM products WHERE id=?")->execute([$id]);

echo "<div class='alert alert-success'>✅ Đã xóa sản phẩm thành công!</div>";
echo "<a href='products.php' class='btn btn-primary mt-3'>Quay lại danh sách</a>";

