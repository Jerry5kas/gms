<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

$result = $conn->query("
    SELECT ii.*, 
           ic.name as category_name,
           u.name as unit_name,
           u.symbol as unit_symbol
    FROM inventory_items ii
    LEFT JOIN inventory_categories ic ON ii.category_id = ic.id
    LEFT JOIN units u ON ii.unit_id = u.id
    ORDER BY ii.id DESC
");

$rowsHtml = '';
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $rowsHtml .= '<tr>';
        $rowsHtml .= table_row_user($row['name'], $row['code'] ?? 'N/A');
        $rowsHtml .= '<td><span class="table-date">' . htmlspecialchars($row['category_name'] ?? 'N/A') . '</span></td>';
        $rowsHtml .= '<td><span class="table-date">' . number_format($row['current_stock'], 2) . ' ' . htmlspecialchars($row['unit_symbol'] ?? $row['unit_name'] ?? '') . '</span></td>';
        $rowsHtml .= table_status_badge($row['status']);
        $rowsHtml .= '<td>';
        $rowsHtml .= '<a href="edit.php?id=' . $row['id'] . '" class="table-action-btn">Edit</a> ';
        $rowsHtml .= '<a href="../transactions/index.php?item_id=' . $row['id'] . '" class="table-action-btn" style="background: #3b82f6; color: white;">Transactions</a> ';
        $rowsHtml .= '<a href="delete.php?id=' . $row['id'] . '" class="table-action-btn danger" onclick="return confirm(\'Are you sure you want to delete this item?\')">Delete</a>';
        $rowsHtml .= '</td>';
        $rowsHtml .= '</tr>';
    }
}

layout_start('Inventory Items');
render_table('Inventory Items', 'create.php', 'Add Item', 
    ['Item', 'Category', 'Current Stock', 'Status', 'Action'], 
    $rowsHtml, '📦', 'No items found');
layout_end();
?>

