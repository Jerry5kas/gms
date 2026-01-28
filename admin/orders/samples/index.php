<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

$result = $conn->query("
    SELECT so.*, 
           c.name as client_name
    FROM sample_orders so
    LEFT JOIN clients c ON so.client_id = c.id
    ORDER BY so.sample_date DESC, so.id DESC
");

$rowsHtml = '';
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $rowsHtml .= '<tr>';
        $rowsHtml .= table_row_user($row['client_name'] ?? 'N/A', 'Sample ID: ' . $row['id']);
        $rowsHtml .= '<td><span class="table-date">' . date('d/m/Y', strtotime($row['sample_date'])) . '</span></td>';
        $rowsHtml .= '<td><span class="table-date">' . htmlspecialchars(substr($row['description'] ?? 'N/A', 0, 50)) . (strlen($row['description'] ?? '') > 50 ? '...' : '') . '</span></td>';
        $rowsHtml .= '<td><span class="status-badge ' . (strtolower($row['status']) === 'pending' ? 'inactive' : 'active') . '">' . htmlspecialchars($row['status']) . '</span></td>';
        $rowsHtml .= table_actions('edit.php?id=' . $row['id'], 'delete.php?id=' . $row['id'], 'Are you sure you want to delete this sample order?');
        $rowsHtml .= '</tr>';
    }
}

layout_start('Sample Orders');
render_table('Sample Orders', 'create.php', 'Add Sample Order', 
    ['Client', 'Sample Date', 'Description', 'Status', 'Action'], 
    $rowsHtml, '📦', 'No sample orders found');
layout_end();
?>

