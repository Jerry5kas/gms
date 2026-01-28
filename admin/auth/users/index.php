<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

// Check if role_id column exists
$checkColumn = $conn->query("SHOW COLUMNS FROM users LIKE 'role_id'");
$hasRoleId = $checkColumn && $checkColumn->num_rows > 0;

if ($hasRoleId) {
    $result = $conn->query("SELECT u.*, r.name as role_name FROM users u LEFT JOIN roles r ON u.role_id = r.id ORDER BY u.id DESC");
} else {
    // Fallback if role_id doesn't exist yet
    $result = $conn->query("SELECT u.*, NULL as role_name FROM users u ORDER BY u.id DESC");
}

$rowsHtml = '';
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $name = $row['username'] ?? $row['email'] ?? 'User';
        $rowsHtml .= '<tr>';
        $rowsHtml .= table_row_user($name, $row['email'] ?? 'N/A');
        $rowsHtml .= '<td><span class="table-date">' . htmlspecialchars($row['role_name'] ?? 'No Role') . '</span></td>';
        $rowsHtml .= table_status_badge($row['status']);
        $rowsHtml .= table_actions('edit.php?id=' . $row['id'], 'delete.php?id=' . $row['id']);
        $rowsHtml .= '</tr>';
    }
}

layout_start('Users');
render_table('Users Table', 'create.php', 'Add User', 
    ['User', 'Role', 'Status', 'Action'], 
    $rowsHtml, '👥', 'No users found');
layout_end();
?>

