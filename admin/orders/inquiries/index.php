<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

$result = $conn->query("
    SELECT oi.*, 
           c.name as client_name
    FROM order_inquiries oi
    LEFT JOIN clients c ON oi.client_id = c.id
    ORDER BY oi.inquiry_date DESC, oi.id DESC
");

$rowsHtml = '';
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $rowsHtml .= '<tr>';
        $rowsHtml .= table_row_user($row['client_name'] ?? 'N/A', 'Inquiry ID: ' . $row['id']);
        $rowsHtml .= '<td><span class="table-date">' . date('d/m/Y', strtotime($row['inquiry_date'])) . '</span></td>';
        $rowsHtml .= '<td><span class="table-date">' . htmlspecialchars(substr($row['description'] ?? 'N/A', 0, 50)) . (strlen($row['description'] ?? '') > 50 ? '...' : '') . '</span></td>';
        $rowsHtml .= '<td><span class="status-badge ' . (strtolower($row['status']) === 'pending' ? 'inactive' : 'active') . '">' . htmlspecialchars($row['status']) . '</span></td>';
        $rowsHtml .= table_actions('edit.php?id=' . $row['id'], 'delete.php?id=' . $row['id'], 'Are you sure you want to delete this inquiry?');
        $rowsHtml .= '</tr>';
    }
}

layout_start('Order Inquiries');
render_table('Order Inquiries', 'create.php', 'Add Inquiry', 
    ['Client', 'Inquiry Date', 'Description', 'Status', 'Action'], 
    $rowsHtml, '📋', 'No inquiries found');
layout_end();
?>

