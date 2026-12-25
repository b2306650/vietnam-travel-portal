<?php
// Dữ liệu thực từ AdminController
$monthlyData = $monthlyData ?? [5, 12, 8, 25, 18, 45, 35, 60, 42, 30, 20, 55];
$totalPosts = $totalPosts ?? 0;
$totalUsers = $totalUsers ?? 0;
$totalComments = $totalComments ?? 0;
$pendingPosts = $pendingPosts ?? 0;
$totalPageViews = $totalPageViews ?? 0;
$totalLikes = $totalLikes ?? 0;


$year = date('Y');
$jsData = implode(',', array_values($monthlyData)); 
?>

<style>
    /* Dashboard Wrapper */
    .db-container { animation: fadeIn 1s ease; }

    /* --- STATS CARDS: HIỆU ỨNG NỔI --- */
      .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 35px; }
    .stat-card {
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(15px);
        padding: 25px; border-radius: 28px;
        border: 1px solid rgba(255, 255, 255, 0.6);
        box-shadow: 0 10px 30px -10px rgba(0,0,0,0.05);
        transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    .stat-card:hover { transform: translateY(-8px); box-shadow: 0 20px 40px -15px rgba(56, 189, 248, 0.2); background: #fff; }
    
    .card-label { font-size: 11px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; }
    .card-value { font-size: 30px; font-weight: 900; color: #0f172a; margin: 8px 0; letter-spacing: -1px; }
    .card-meta { font-size: 12px; font-weight: 600; display: flex; align-items: center; gap: 5px; }
    .up { color: #10b981; } .down { color: #f43f5e; }

    /* --- BIỂU ĐỒ NGHỆ THUẬT --- */
    .main-chart-wrapper {
        background: #ffffff;
        padding: 35px; border-radius: 35px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.04);
        position: relative; overflow: hidden;
    }
    .chart-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px; }
    .chart-title h3 { font-size: 20px; font-weight: 850; color: #1e293b; }
    .chart-title p { color: #94a3b8; font-size: 13px; margin-top: 4px; }

    .chart-legend { display: flex; gap: 20px; }
    .legend-item { display: flex; align-items: center; gap: 8px; font-size: 12px; font-weight: 700; color: #64748b; }
    .dot { width: 8px; height: 8px; border-radius: 50%; }

    /* Custom Tooltip Chart.js */
    #chart-tooltip {
        background: rgba(15, 23, 42, 0.9); border-radius: 12px; color: white;
        padding: 10px 15px; font-size: 12px; pointer-events: none;
        position: absolute; transform: translate(-50%, -100%); transition: 0.2s;
    }

    @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
</style>

<div class="db-container">
    <!-- 1. Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <span class="card-label">Tổng bài viết</span>
            <div class="card-value"><?= $totalPosts ?? 0 ?></div>
            <div class="card-meta up"><i class="fas fa-check-circle"></i> Đã phát hành</div>
        </div>
        <div class="stat-card">
            <span class="card-label">Chờ duyệt</span>
            <div class="card-value"><?= $pendingPosts ?? 0 ?></div>
            <div class="card-meta down"><i class="fas fa-clock"></i> Cần xử lý</div>
        </div>
        <div class="stat-card">
            <span class="card-label">Tổng lượt xem</span>
            <div class="card-value"><?= number_format($totalPageViews) ?></div>
            <div class="card-meta up" style="color: #6366f1;"><i class="fas fa-eye"></i> Lượt truy cập</div>
        </div>

        <!-- THÊM THẺ 4: LƯỢT TIM -->
        <div class="stat-card">
            <span class="card-label">Yêu thích</span>
            <div class="card-value"><?= number_format($totalLikes) ?></div>
            <div class="card-meta up" style="color: #ec4899;"><i class="fas fa-heart"></i> Tổng lượt tim</div>
        </div>
        <div class="stat-card">
            <span class="card-label">Thành viên</span>
            <div class="card-value"><?= $totalUsers ?? 0 ?></div>
            <div class="card-meta up"><i class="fas fa-user-plus"></i> Tích cực</div>
        </div>
        <div class="stat-card">
            <span class="card-label">Bình luận</span>
            <div class="card-value"><?= $totalComments ?? 0 ?></div>
            <div class="card-meta up"><i class="fas fa-comments"></i> Tương tác</div>
        </div>
    </div>

    <!-- 2. Biểu đồ chính -->
    <div class="main-chart-wrapper">
        <div class="chart-header">
            <div class="chart-title">
                <h3>Phân tích dữ liệu hành trình</h3>
                <p>Thống kê số lượng bài viết được đăng tải trong năm <?= $year ?></p>
            </div>
            <div class="chart-legend">
                <div class="legend-item"><span class="dot" style="background: #0ea5e9; box-shadow: 0 0 10px #0ea5e9;"></span> Bài viết</div>
            </div>
        </div>
        
        <div style="height: 380px; position: relative;">
            <canvas id="luxChart"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('luxChart').getContext('2d');

// Tạo Gradient cực mịn
const fillGradient = ctx.createLinearGradient(0, 0, 0, 400);
fillGradient.addColorStop(0, 'rgba(14, 165, 233, 0.15)');
fillGradient.addColorStop(0.5, 'rgba(14, 165, 233, 0.05)');
fillGradient.addColorStop(1, 'rgba(14, 165, 233, 0)');

// Dữ liệu thực từ PHP
const realData = [<?= $jsData ?>];

new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Tháng 1', 'Tháng 2', 'Tháng 3', 'Tháng 4', 'Tháng 5', 'Tháng 6', 'Tháng 7', 'Tháng 8', 'Tháng 9', 'Tháng 10', 'Tháng 11', 'Tháng 12'],
        datasets: [{
            label: 'Bài viết',
            data: realData,
            borderColor: '#0ea5e9',
            borderWidth: 4,
            pointBackgroundColor: '#fff',
            pointBorderColor: '#0ea5e9',
            pointBorderWidth: 3,
            pointRadius: 0, // Ẩn điểm mặc định
            pointHoverRadius: 8, // Hiện điểm khi hover
            pointHoverBorderWidth: 4,
            tension: 0.45, // Độ cong cực mượt
            fill: true,
            backgroundColor: fillGradient,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#1e293b',
                padding: 12,
                titleFont: { size: 14, weight: 'bold' },
                bodyFont: { size: 13 },
                displayColors: false,
                cornerRadius: 10,
                intersect: false,
            }
        },
        scales: {
            x: {
                grid: { display: false },
                ticks: { color: '#94a3b8', font: { size: 12, weight: '600' } }
            },
            y: {
                beginAtZero: true,
                grid: { color: 'rgba(241, 245, 249, 1)', drawBorder: false },
                ticks: {
                    color: '#94a3b8',
                    font: { size: 12 },
                    stepSize: 20,
                    padding: 10
                }
            }
        },
        interaction: {
            mode: 'index',
            intersect: false,
        }
    }
});
</script>