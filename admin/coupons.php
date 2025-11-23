<?php
include 'includes/header.php';
require_once '../config/database.php';
$db = (new Database())->getConnection();

$stmt = $db->query("SELECT * FROM coupons ORDER BY id DESC");
$coupons = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>📋 Danh sách mã giảm giá</h2>
<a href="coupon_add.php" class="btn btn-success mb-3">➕ Thêm mới</a>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Mã</th>
            <th>Loại</th>
            <th>Giá trị</th>
            <th>Số lần dùng</th>
            <th>Ngày bắt đầu</th>
            <th>Ngày kết thúc</th>
            <th>Trạng thái</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($coupons as $c): ?>
        <tr>
            <td><?= $c['id'] ?></td>
            <td><?= htmlspecialchars($c['code']) ?></td>
            <td><?= $c['discount_type']=='percent' ? 'Phần trăm' : 'Số tiền' ?></td>
            <td><?= $c['discount_value'] ?></td>
            <td><?= $c['used_count'] ?>/<?= $c['usage_limit'] ?? '∞' ?></td>
            <td><?= $c['start_date'] ?></td>
            <td><?= $c['end_date'] ?></td>
            <td><?= $c['status'] ? 'Active' : 'Inactive' ?></td>
            <td>
                <a href="coupon_edit.php?id=<?= $c['id'] ?>" class="btn btn-primary btn-sm">Sửa</a>
                <a href="coupon_delete.php?id=<?= $c['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xóa?')">Xóa</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include 'includes/footer.php'; ?>

