<?php
include "../middleware/auth_check.php";
include "../config/db.php";
include "../includes/header.php";
include "../includes/sidebar.php";

// Get dashboard statistics with error handling
$orderCount = 0;
$productCount = 0;
$staffCount = 0;
$pendingOrders = 0;
$completedOrders = 0;
$totalRevenue = 0;
$activeStaff = 0;

try {
    $orderResult = $conn->query("SELECT COUNT(*) AS total FROM orders");
    if ($orderResult) $orderCount = $orderResult->fetch_assoc()['total'] ?? 0;
    
    $productResult = $conn->query("SELECT COUNT(*) AS total FROM products");
    if ($productResult) $productCount = $productResult->fetch_assoc()['total'] ?? 0;
    
    $staffResult = $conn->query("SELECT COUNT(*) AS total FROM staff");
    if ($staffResult) $staffCount = $staffResult->fetch_assoc()['total'] ?? 0;
    
    $pendingResult = $conn->query("SELECT COUNT(*) AS total FROM orders WHERE status='pending' OR status='in_progress'");
    if ($pendingResult) $pendingOrders = $pendingResult->fetch_assoc()['total'] ?? 0;
    
    $completedResult = $conn->query("SELECT COUNT(*) AS total FROM orders WHERE status='completed' OR status='dispatched'");
    if ($completedResult) $completedOrders = $completedResult->fetch_assoc()['total'] ?? 0;
    
    $revenueResult = $conn->query("SELECT SUM(total_amount) AS total FROM orders WHERE status='completed'");
    if ($revenueResult) {
        $revenueData = $revenueResult->fetch_assoc();
        $totalRevenue = $revenueData['total'] ?? 0;
    }
} catch (Exception $e) {
    // Silently handle errors - tables might not exist yet
}
?>

<div class="main">
    <div class="main-header">
        <h1>Dashboard</h1>
        <div class="header-actions">
            <span style="color: #64748b; font-size: 14px;"><?= date('l, F j, Y') ?></span>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="dashboard-grid">
        <div class="stat-card">
            <div class="stat-card-header">
                <h3 class="stat-card-title">Total Orders</h3>
                <div class="stat-card-icon blue">📦</div>
            </div>
            <p class="stat-card-value"><?= number_format($orderCount) ?></p>
            <div class="stat-card-change positive">
                <span>All time orders</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-card-header">
                <h3 class="stat-card-title">Pending Orders</h3>
                <div class="stat-card-icon orange">⏳</div>
            </div>
            <p class="stat-card-value"><?= number_format($pendingOrders) ?></p>
            <div class="stat-card-change <?= $pendingOrders > 0 ? 'negative' : 'positive' ?>">
                <span><?= $pendingOrders > 0 ? 'Requires attention' : 'All clear' ?></span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-card-header">
                <h3 class="stat-card-title">Total Staff</h3>
                <div class="stat-card-icon purple">👥</div>
            </div>
            <p class="stat-card-value"><?= number_format($staffCount) ?></p>
            <div class="stat-card-change positive">
                <span>Active employees</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-card-header">
                <h3 class="stat-card-title">Products</h3>
                <div class="stat-card-icon green">👕</div>
            </div>
            <p class="stat-card-value"><?= number_format($productCount) ?></p>
            <div class="stat-card-change positive">
                <span>Total products</span>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="charts-grid">
        <div class="chart-card">
            <div class="chart-card-header">
                <h3 class="chart-card-title">Order Status Overview</h3>
                <p class="chart-card-subtitle">Current order distribution</p>
            </div>
            <div class="chart-placeholder">
                📊 Chart: Order Status Distribution
                <br><small style="color: #94a3b8; margin-top: 8px; display: block;">Chart integration coming soon</small>
            </div>
        </div>

        <div class="chart-card">
            <div class="chart-card-header">
                <h3 class="chart-card-title">Production Performance</h3>
                <p class="chart-card-subtitle">Monthly production trends</p>
            </div>
            <div class="chart-placeholder">
                📈 Chart: Production Trends
                <br><small style="color: #94a3b8; margin-top: 8px; display: block;">Chart integration coming soon</small>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="recent-activity">
        <div class="recent-activity-header">
            <h3 class="recent-activity-title">Recent Activity</h3>
        </div>
        
        <div class="activity-item">
            <div class="activity-icon blue">📦</div>
            <div class="activity-content">
                <div class="activity-title">New orders received</div>
                <div class="activity-time"><?= $orderCount ?> total orders in system</div>
            </div>
        </div>
        
        <div class="activity-item">
            <div class="activity-icon green">✅</div>
            <div class="activity-content">
                <div class="activity-title">Completed orders</div>
                <div class="activity-time"><?= $completedOrders ?> orders completed</div>
            </div>
        </div>
        
        <div class="activity-item">
            <div class="activity-icon orange">⏳</div>
            <div class="activity-content">
                <div class="activity-title">Pending orders</div>
                <div class="activity-time"><?= $pendingOrders ?> orders require attention</div>
            </div>
        </div>
        
        <div class="activity-item">
            <div class="activity-icon purple">👥</div>
            <div class="activity-content">
                <div class="activity-title">Staff management</div>
                <div class="activity-time"><?= $staffCount ?> staff members registered</div>
            </div>
        </div>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
