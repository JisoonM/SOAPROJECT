<?php
$extra_css = ['/SOA/assets/css/dashboard.css'];
require_once __DIR__ . '/includes/header.php';

if (!is_logged_in()) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/config/database.php';

// Fetch stats
try {
    // Active students
    $stmt = $pdo->query('SELECT COUNT(*) as cnt FROM students WHERE status = "active"');
    $active_students = $stmt->fetchColumn() ?: 0;
    
    // Total payments this month
    $stmt = $pdo->query('SELECT COALESCE(SUM(amount), 0) as total FROM payments WHERE MONTH(payment_date) = MONTH(CURRENT_DATE)');
    $monthly_payments = $stmt->fetchColumn() ?: 0;
    
    // Pending notifications
    $stmt = $pdo->query('SELECT COUNT(*) as cnt FROM notifications WHERE status = "queued"');
    $pending_notifications = $stmt->fetchColumn() ?: 0;
    
} catch (Exception $e) {
    // Handle gracefully if tables don't exist yet
    $active_students = 0;
    $monthly_payments = 0;
    $pending_notifications = 0;
}
?>

<div class="dashboard-container">
    <h1>Dashboard</h1>
    <p class="text-muted">Welcome to Wellspring of Grace School Inc. SOA System</p>
    
    <!-- Stats Grid -->
    <div class="dashboard-grid">
        <div class="stat-card">
            <h3>Active Students</h3>
            <div class="value"><?= number_format($active_students) ?></div>
            <div class="trend">↑ 12% from last month</div>
        </div>
        
        <div class="stat-card">
            <h3>Monthly Collections</h3>
            <div class="value">₱<?= number_format($monthly_payments, 2) ?></div>
            <div class="trend">↑ 8% from last month</div>
        </div>
        
        <div class="stat-card">
            <h3>Pending Notifications</h3>
            <div class="value"><?= number_format($pending_notifications) ?></div>
            <div class="trend" style="color: #f472b6">Requires attention</div>
        </div>
    </div>

    <!-- Charts Grid -->
    <div class="chart-grid">
        <!-- Monthly Collections Bar Chart -->
        <div class="chart-card">
            <h3>Collections Trend</h3>
            <div class="bar-chart">
                <div class="bar" style="height: 60%"></div>
                <div class="bar" style="height: 80%"></div>
                <div class="bar" style="height: 40%"></div>
                <div class="bar" style="height: 90%"></div>
                <div class="bar" style="height: 70%"></div>
                <div class="bar" style="height: 85%"></div>
            </div>
        </div>

        <!-- Student Distribution Chart -->
        <div class="chart-card">
            <h3>Student Distribution</h3>
            <div class="donut-chart"></div>
            <div class="chart-legend">
                <div class="legend-item">
                    <div class="legend-color" style="background: #60a5fa"></div>
                    <span>Active</span>
                </div>
                <div class="legend-item">
                    <div class="legend-color" style="background: #34d399"></div>
                    <span>New</span>
                </div>
                <div class="legend-item">
                    <div class="legend-color" style="background: #f472b6"></div>
                    <span>Graduated</span>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php';
