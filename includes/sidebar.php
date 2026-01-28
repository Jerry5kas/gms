<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$username = $_SESSION['username'] ?? 'Admin';
$userInitial = strtoupper(substr($username, 0, 1));

// Calculate base path to admin directory
$scriptPath = $_SERVER['SCRIPT_NAME'];
$adminBasePath = '';
if (strpos($scriptPath, '/admin/') !== false) {
    // Get the path after /admin/
    $pathParts = explode('/admin/', $scriptPath);
    if (isset($pathParts[1])) {
        // Get directory path (remove filename)
        $subPath = dirname($pathParts[1]);
        // Count directory levels (e.g., "auth/users" = 2 levels)
        if ($subPath !== '.' && $subPath !== '') {
            $depth = substr_count($subPath, '/') + 1;
            $adminBasePath = str_repeat('../', $depth);
        }
    }
}
?>
<div class="sidebar">
    <div class="sidebar-header">
        <h2>🧵 Garments GMS</h2>
    </div>
    
    <nav class="sidebar-nav">
        <div class="nav-section">
            <div class="nav-section-title">Main</div>
            <a href="<?= $adminBasePath ?>dashboard.php" class="nav-item <?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">
                <span class="nav-item-icon">📊</span>
                <span class="nav-item-text">Dashboard</span>
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-section-title">Auth & Users</div>
            <a href="<?= $adminBasePath ?>auth/users/index.php" class="nav-item <?= strpos($currentPage, 'users') !== false && strpos($_SERVER['REQUEST_URI'], 'auth') !== false ? 'active' : '' ?>">
                <span class="nav-item-icon">👥</span>
                <span class="nav-item-text">Users</span>
            </a>
            <a href="<?= $adminBasePath ?>auth/roles/index.php" class="nav-item <?= strpos($currentPage, 'roles') !== false ? 'active' : '' ?>">
                <span class="nav-item-icon">👤</span>
                <span class="nav-item-text">Roles</span>
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-section-title">Settings</div>
            <a href="<?= $adminBasePath ?>settings/designations/index.php" class="nav-item <?= strpos($currentPage, 'designations') !== false ? 'active' : '' ?>">
                <span class="nav-item-icon">👔</span>
                <span class="nav-item-text">Designations</span>
            </a>
            <a href="<?= $adminBasePath ?>settings/shifts/index.php" class="nav-item <?= strpos($currentPage, 'shifts') !== false ? 'active' : '' ?>">
                <span class="nav-item-icon">⏰</span>
                <span class="nav-item-text">Shifts</span>
            </a>
            <a href="<?= $adminBasePath ?>settings/salary_types/index.php" class="nav-item <?= strpos($currentPage, 'salary_types') !== false ? 'active' : '' ?>">
                <span class="nav-item-icon">💰</span>
                <span class="nav-item-text">Salary Types</span>
            </a>
            <a href="<?= $adminBasePath ?>settings/units/index.php" class="nav-item <?= strpos($currentPage, 'units') !== false && strpos($_SERVER['REQUEST_URI'], 'settings') !== false ? 'active' : '' ?>">
                <span class="nav-item-icon">📏</span>
                <span class="nav-item-text">Units</span>
            </a>
            <a href="<?= $adminBasePath ?>settings/order_statuses/index.php" class="nav-item <?= strpos($currentPage, 'order_statuses') !== false ? 'active' : '' ?>">
                <span class="nav-item-icon">📋</span>
                <span class="nav-item-text">Order Statuses</span>
            </a>
            <a href="<?= $adminBasePath ?>settings/payment_modes/index.php" class="nav-item <?= strpos($currentPage, 'payment_modes') !== false ? 'active' : '' ?>">
                <span class="nav-item-icon">💳</span>
                <span class="nav-item-text">Payment Modes</span>
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-section-title">Clients</div>
            <a href="<?= $adminBasePath ?>clients/index.php" class="nav-item <?= strpos($currentPage, 'clients') !== false && strpos($_SERVER['REQUEST_URI'], 'contacts') === false && strpos($_SERVER['REQUEST_URI'], 'documents') === false ? 'active' : '' ?>">
                <span class="nav-item-icon">🏢</span>
                <span class="nav-item-text">Clients</span>
            </a>
            <a href="<?= $adminBasePath ?>clients/contacts/index.php" class="nav-item <?= strpos($_SERVER['REQUEST_URI'], 'contacts') !== false ? 'active' : '' ?>">
                <span class="nav-item-icon">📞</span>
                <span class="nav-item-text">Client Contacts</span>
            </a>
            <a href="<?= $adminBasePath ?>clients/documents/index.php" class="nav-item <?= strpos($_SERVER['REQUEST_URI'], 'documents') !== false ? 'active' : '' ?>">
                <span class="nav-item-icon">📄</span>
                <span class="nav-item-text">Client Documents</span>
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-section-title">Orders</div>
            <a href="<?= $adminBasePath ?>orders/index.php" class="nav-item <?= strpos($currentPage, 'orders') !== false && strpos($_SERVER['REQUEST_URI'], 'inquiries') === false && strpos($_SERVER['REQUEST_URI'], 'samples') === false && strpos($_SERVER['REQUEST_URI'], 'styles') === false && strpos($_SERVER['REQUEST_URI'], 'sizes') === false && strpos($_SERVER['REQUEST_URI'], 'colors') === false && strpos($_SERVER['REQUEST_URI'], 'status_logs') === false ? 'active' : '' ?>">
                <span class="nav-item-icon">📦</span>
                <span class="nav-item-text">Orders</span>
            </a>
            <a href="<?= $adminBasePath ?>orders/create.php" class="nav-item">
                <span class="nav-item-icon">➕</span>
                <span class="nav-item-text">New Order</span>
            </a>
            <a href="<?= $adminBasePath ?>orders/inquiries/index.php" class="nav-item <?= strpos($_SERVER['REQUEST_URI'], 'inquiries') !== false ? 'active' : '' ?>">
                <span class="nav-item-icon">📋</span>
                <span class="nav-item-text">Inquiries</span>
            </a>
            <a href="<?= $adminBasePath ?>orders/samples/index.php" class="nav-item <?= strpos($_SERVER['REQUEST_URI'], 'samples') !== false ? 'active' : '' ?>">
                <span class="nav-item-icon">📦</span>
                <span class="nav-item-text">Sample Orders</span>
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-section-title">Production</div>
            <a href="<?= $adminBasePath ?>production/entries/index.php" class="nav-item <?= strpos($_SERVER['REQUEST_URI'], 'production/entries') !== false ? 'active' : '' ?>">
                <span class="nav-item-icon">🏭</span>
                <span class="nav-item-text">Production Entries</span>
            </a>
            <a href="<?= $adminBasePath ?>production/targets/index.php" class="nav-item <?= strpos($_SERVER['REQUEST_URI'], 'production/targets') !== false ? 'active' : '' ?>">
                <span class="nav-item-icon">🎯</span>
                <span class="nav-item-text">Production Targets</span>
            </a>
            <a href="<?= $adminBasePath ?>departments/index.php" class="nav-item <?= strpos($currentPage, 'departments') !== false ? 'active' : '' ?>">
                <span class="nav-item-icon">🏢</span>
                <span class="nav-item-text">Departments</span>
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-section-title">Inventory</div>
            <a href="<?= $adminBasePath ?>inventory/categories/index.php" class="nav-item <?= strpos($_SERVER['REQUEST_URI'], 'inventory/categories') !== false ? 'active' : '' ?>">
                <span class="nav-item-icon">📦</span>
                <span class="nav-item-text">Categories</span>
            </a>
            <a href="<?= $adminBasePath ?>inventory/items/index.php" class="nav-item <?= strpos($_SERVER['REQUEST_URI'], 'inventory/items') !== false ? 'active' : '' ?>">
                <span class="nav-item-icon">📋</span>
                <span class="nav-item-text">Items</span>
            </a>
            <a href="<?= $adminBasePath ?>inventory/transactions/index.php" class="nav-item <?= strpos($_SERVER['REQUEST_URI'], 'inventory/transactions') !== false ? 'active' : '' ?>">
                <span class="nav-item-icon">📊</span>
                <span class="nav-item-text">Transactions</span>
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-section-title">Staff & HR</div>
            <a href="<?= $adminBasePath ?>staff/index.php" class="nav-item <?= strpos($currentPage, 'staff') !== false && strpos($_SERVER['REQUEST_URI'], 'attendance') === false && strpos($_SERVER['REQUEST_URI'], 'salaries') === false ? 'active' : '' ?>">
                <span class="nav-item-icon">👥</span>
                <span class="nav-item-text">Staff</span>
            </a>
            <a href="<?= $adminBasePath ?>staff/create.php" class="nav-item">
                <span class="nav-item-icon">➕</span>
                <span class="nav-item-text">Add Staff</span>
            </a>
            <a href="<?= $adminBasePath ?>staff/attendance/index.php" class="nav-item <?= strpos($_SERVER['REQUEST_URI'], 'attendance') !== false ? 'active' : '' ?>">
                <span class="nav-item-icon">⏰</span>
                <span class="nav-item-text">Attendance</span>
            </a>
            <a href="<?= $adminBasePath ?>staff/salaries/index.php" class="nav-item <?= strpos($_SERVER['REQUEST_URI'], 'salaries') !== false ? 'active' : '' ?>">
                <span class="nav-item-icon">💰</span>
                <span class="nav-item-text">Salaries</span>
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-section-title">Location & Units</div>
            <a href="<?= $adminBasePath ?>locations/index.php" class="nav-item <?= strpos($currentPage, 'locations') !== false ? 'active' : '' ?>">
                <span class="nav-item-icon">📍</span>
                <span class="nav-item-text">Locations</span>
            </a>
            <a href="<?= $adminBasePath ?>units/index.php" class="nav-item <?= strpos($currentPage, 'units') !== false ? 'active' : '' ?>">
                <span class="nav-item-icon">🏢</span>
                <span class="nav-item-text">Units</span>
            </a>
            <a href="<?= $adminBasePath ?>floors/index.php" class="nav-item <?= strpos($currentPage, 'floors') !== false ? 'active' : '' ?>">
                <span class="nav-item-icon">🏗️</span>
                <span class="nav-item-text">Floors</span>
            </a>
            <a href="<?= $adminBasePath ?>sections/index.php" class="nav-item <?= strpos($currentPage, 'sections') !== false ? 'active' : '' ?>">
                <span class="nav-item-icon">📐</span>
                <span class="nav-item-text">Sections</span>
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-section-title">Finance</div>
            <a href="<?= $adminBasePath ?>payments/index.php" class="nav-item <?= strpos($currentPage, 'payments') !== false ? 'active' : '' ?>">
                <span class="nav-item-icon">💰</span>
                <span class="nav-item-text">Payments</span>
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-section-title">Reports</div>
            <a href="<?= $adminBasePath ?>reports/index.php" class="nav-item <?= strpos($currentPage, 'reports') !== false ? 'active' : '' ?>">
                <span class="nav-item-icon">📈</span>
                <span class="nav-item-text">Reports</span>
            </a>
        </div>
    </nav>

    <div class="sidebar-footer">
        <div class="user-info">
            <div class="user-avatar"><?= $userInitial ?></div>
            <div class="user-details">
                <div class="user-name"><?= htmlspecialchars($username) ?></div>
                <div class="user-role">Administrator</div>
            </div>
        </div>
        <a href="<?= $adminBasePath ?>auth/logout.php" class="logout-link">🚪 Logout</a>
    </div>
</div>
