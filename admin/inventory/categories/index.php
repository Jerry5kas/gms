<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

$result = $conn->query("SELECT * FROM inventory_categories ORDER BY id DESC");

$rowsHtml = '';
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $rowsHtml .= '<tr>';
        $rowsHtml .= table_row_user($row['name'], 'ID: ' . $row['id']);
        $rowsHtml .= '<td><span class="table-date">' . htmlspecialchars(substr($row['description'] ?? 'N/A', 0, 50)) . (strlen($row['description'] ?? '') > 50 ? '...' : '') . '</span></td>';
        $rowsHtml .= table_status_badge($row['status']);
        $rowsHtml .= table_date($row['created_at'] ?? 'now');
        $rowsHtml .= table_actions('edit.php?id=' . $row['id'], 'delete.php?id=' . $row['id'], 'Are you sure you want to delete this category?');
        $rowsHtml .= '</tr>';
    }
}

layout_start('Inventory Categories');
render_table('Inventory Categories', 'create.php', 'Add Category', 
    ['Category', 'Description', 'Status', 'Created', 'Action'], 
    $rowsHtml, '📦', 'No categories found');
layout_end();
?>

