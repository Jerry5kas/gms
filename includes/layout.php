<?php
/**
 * Layout System - Provides consistent page structure
 */

function layout_start($pageTitle = '', $showHeader = true) {
    include __DIR__ . '/header.php';
    include __DIR__ . '/sidebar.php';
    
    echo '<div class="main">';
    if ($showHeader && !empty($pageTitle)) {
        echo '<div class="main-header">';
        echo '<h1>' . htmlspecialchars($pageTitle) . '</h1>';
        echo '</div>';
    }
}

function layout_end() {
    echo '</div>'; // Close .main
    include __DIR__ . '/footer.php';
}
?>
