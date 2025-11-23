<?php
include 'includes/header.php';
require_once '../config/database.php';
$db = (new Database())->getConnection();

// ----------------------------
// Dữ liệu thống kê
// ----------------------------

// Tổng doanh thu từ đơn hàng đã hoàn thành
$stmt = $db->query("SELECT SUM(final_amount) as total_revenue FROM orders WHERE status='completed'");
$totalRevenue = $stmt->fetch(PDO::FETCH_ASSOC)['total_revenue'] ?? 0;

// Tổng số đơn hàng
$stmt = $db->query("SELECT COUNT(*) as total_orders FROM orders");
$totalOrders = $stmt->fetch(PDO::FETCH_ASSOC)['total_orders'] ?? 0;

// Tổng số khách hàng
$stmt = $db->query("SELECT COUNT(*) as total_customers FROM customers");
$totalCustomers = $stmt->fetch(PDO::FETCH_ASSOC)['total_customers'] ?? 0;

// Doanh thu theo tháng
$stmt = $db->query("SELECT MONTH(created_at) as month, SUM(final_amount) as revenue
                    FROM orders
                    WHERE status='completed'
                    GROUP BY MONTH(created_at)
                    ORDER BY MONTH(created_at)");
$monthlyRevenue = $stmt->fetchAll(PDO::FETCH_ASSOC);

$months = [];
$revenues = [];
foreach($monthlyRevenue as $m){
    $months[] = "Tháng ".$m['month'];
    $revenues[] = $m['revenue'];
}

?>

<div class="container mt-4">
  <h2 class="text-center mb-4 fw-bold">📊 Bảng điều khiển quản trị</h2>
  
  <div class="row g-4 mb-4">
    <!-- Card thống kê -->
    <div class="col-md-4">
      <div class="card shadow-sm text-center p-4 border-0 card-hover bg-primary text-white rounded-4">
        <div class="fs-1 mb-2">💰</div>
        <h5 class="fw-bold">Tổng doanh thu</h5>
        <p class="mb-0"><?= number_format($totalRevenue) ?> đ</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card shadow-sm text-center p-4 border-0 card-hover bg-success text-white rounded-4">
        <div class="fs-1 mb-2">🛒</div>
        <h5 class="fw-bold">Tổng số đơn hàng</h5>
        <p class="mb-0"><?= $totalOrders ?></p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card shadow-sm text-center p-4 border-0 card-hover bg-warning text-dark rounded-4">
        <div class="fs-1 mb-2">👤</div>
        <h5 class="fw-bold">Tổng khách hàng</h5>
        <p class="mb-0"><?= $totalCustomers ?></p>
      </div>
    </div>
  </div>

  <!-- Card liên kết quản lý -->
  <div class="row g-4 mb-5">
    <div class="col-md-4">
      <a href="products.php" class="text-decoration-none">
        <div class="card shadow-sm text-center p-4 border-0 card-hover bg-info text-dark rounded-4">
          <div class="fs-1 mb-2">📦</div>
          <h5 class="fw-bold">Quản lý sản phẩm</h5>
          <p class="mb-0">Xem, thêm, sửa, xóa sản phẩm</p>
        </div>
      </a>
    </div>
    <div class="col-md-4">
      <a href="orders.php" class="text-decoration-none">
        <div class="card shadow-sm text-center p-4 border-0 card-hover bg-success text-white rounded-4">
          <div class="fs-1 mb-2">🛒</div>
          <h5 class="fw-bold">Quản lý đơn hàng</h5>
          <p class="mb-0">Theo dõi & xử lý đơn hàng</p>
        </div>
      </a>
    </div>
    <div class="col-md-4">
      <a href="customers.php" class="text-decoration-none">
        <div class="card shadow-sm text-center p-4 border-0 card-hover bg-warning text-dark rounded-4">
          <div class="fs-1 mb-2">👤</div>
          <h5 class="fw-bold">Quản lý khách hàng</h5>
          <p class="mb-0">Danh sách khách hàng</p>
        </div>
      </a>
    </div>
    <div class="col-md-4">
      <a href="categories.php" class="text-decoration-none">
        <div class="card shadow-sm text-center p-4 border-0 card-hover bg-secondary text-white rounded-4">
          <div class="fs-1 mb-2">📁</div>
          <h5 class="fw-bold">Quản lý danh mục</h5>
          <p class="mb-0">Tổ chức sản phẩm theo nhóm</p>
        </div>
      </a>
    </div>
    <div class="col-md-4">
      <a href="banners.php" class="text-decoration-none">
        <div class="card shadow-sm text-center p-4 border-0 card-hover bg-dark text-white rounded-4">
          <div class="fs-1 mb-2">🖼️</div>
          <h5 class="fw-bold">Quản lý banner</h5>
          <p class="mb-0">Chỉnh sửa hình ảnh quảng cáo</p>
        </div>
      </a>
    </div>
    <div class="col-md-4">
      <a href="coupons.php" class="text-decoration-none">
        <div class="card shadow-sm text-center p-4 border-0 card-hover bg-danger text-white rounded-4">
          <div class="fs-1 mb-2">💸</div>
          <h5 class="fw-bold">Quản lý mã giảm giá</h5>
          <p class="mb-0">Tạo & quản lý coupon khuyến mãi</p>
        </div>
      </a>
    </div>
  </div>

  <!-- Biểu đồ doanh thu theo tháng -->
  <h4 class="mb-3">💰 Doanh thu theo tháng</h4>
  <canvas id="revenueChart" width="400" height="150"></canvas>
</div>

<style>
.card-hover {
  transition: all 0.3s ease;
}
.card-hover:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 20px rgba(0,0,0,0.2);
}
</style>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('revenueChart').getContext('2d');
const revenueChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($months) ?>,
        datasets: [{
            label: 'Doanh thu (VNĐ)',
            data: <?= json_encode($revenues) ?>,
            backgroundColor: 'rgba(54, 162, 235, 0.6)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return value.toLocaleString() + ' đ';
                    }
                }
            }
        }
    }
});
</script>

<?php include 'includes/footer.php'; ?>
