<?php
include 'includes/header.php';
require_once '../config/database.php';
$db = (new Database())->getConnection();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $code = strtoupper($_POST['code'] ?? '');
    $description = $_POST['description'] ?? '';
    $discount_type = $_POST['discount_type'] ?? 'percent';
    $discount_value = $_POST['discount_value'] ?? 0;
    $min_order_value = $_POST['min_order_value'] ?: 0;
    $max_discount = $_POST['max_discount'] ?: NULL;
    $usage_limit = $_POST['usage_limit'] ?: NULL;
    $start_date = $_POST['start_date'] ?? NULL;
    $end_date = $_POST['end_date'] ?? NULL;
    $status = isset($_POST['status']) ? 1 : 0;

    $stmt = $db->prepare("INSERT INTO coupons 
        (code, description, discount_type, discount_value, min_order_value, max_discount, usage_limit, start_date, end_date, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$code, $description, $discount_type, $discount_value, $min_order_value, $max_discount, $usage_limit, $start_date, $end_date, $status]);

    echo "<div class='alert alert-success'>✅ Thêm mã giảm giá thành công!</div>";
}
?>

<h2>➕ Thêm mã giảm giá</h2>
<form method="post" action="coupon_add.php">
    <div class="mb-3">
        <label>Mã</label>
        <input type="text" name="code" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Mô tả</label>
        <textarea name="description" class="form-control"></textarea>
    </div>
    <div class="mb-3">
        <label>Loại</label>
        <select name="discount_type" class="form-control">
            <option value="percent">Phần trăm (%)</option>
            <option value="fixed">Số tiền (đ)</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Giá trị</label>
        <input type="number" name="discount_value" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Đơn hàng tối thiểu</label>
        <input type="number" name="min_order_value" class="form-control" value="0">
    </div>
    <div class="mb-3">
        <label>Giảm tối đa (nếu %)</label>
        <input type="number" name="max_discount" class="form-control">
    </div>
    <div class="mb-3">
        <label>Giới hạn số lần sử dụng</label>
        <input type="number" name="usage_limit" class="form-control">
    </div>
    <div class="mb-3">
        <label>Ngày bắt đầu</label>
        <input type="datetime-local" name="start_date" class="form-control">
    </div>
    <div class="mb-3">
        <label>Ngày kết thúc</label>
        <input type="datetime-local" name="end_date" class="form-control">
    </div>
    <div class="mb-3 form-check">
        <input type="checkbox" name="status" class="form-check-input" checked>
        <label class="form-check-label">Active</label>
    </div>
    <button class="btn btn-success">Thêm</button>
</form>

<?php include 'includes/footer.php'; ?>
