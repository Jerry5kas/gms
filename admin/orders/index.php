<?php
include('../../middleware/auth_check.php');
include('../../config/db.php');
include('../../includes/layout.php');
include('../../includes/components.php');

$result = $conn->query("
    SELECT o.*, 
           c.name as client_name,
           os.name as status_name,
           os.color as status_color
    FROM orders o
    LEFT JOIN clients c ON o.client_id = c.id
    LEFT JOIN order_statuses os ON o.status_id = os.id
    ORDER BY o.id DESC
");

$rowsHtml = '';
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $rowsHtml .= '<tr>';
        $rowsHtml .= table_row_user($row['order_no'], 'Client: ' . ($row['client_name'] ?? 'N/A'));
        $rowsHtml .= '<td><span class="table-date">' . htmlspecialchars($row['order_type'] ?? 'N/A') . '</span></td>';
        $rowsHtml .= '<td><span class="table-date">' . ($row['delivery_date'] ? date('d/m/Y', strtotime($row['delivery_date'])) : 'N/A') . '</span></td>';
        $rowsHtml .= '<td><span class="table-date">₹' . number_format($row['total_amount'] ?? 0, 2) . '</span></td>';
        if ($row['status_name']) {
            $statusColor = $row['status_color'] ?? '#6b7280';
            $rowsHtml .= '<td><span class="status-badge" style="background-color: ' . htmlspecialchars($statusColor) . ';">' . htmlspecialchars($row['status_name']) . '</span></td>';
        } else {
            $rowsHtml .= '<td><span class="table-date">N/A</span></td>';
        }
        $rowsHtml .= '<td>';
        $rowsHtml .= '<a href="edit.php?id=' . $row['id'] . '" class="table-action-btn">Edit</a> ';
        $rowsHtml .= '<a href="styles/index.php?order_id=' . $row['id'] . '" class="table-action-btn" style="background: #3b82f6; color: white;">Styles</a> ';
        $rowsHtml .= '<a href="sizes/index.php?order_id=' . $row['id'] . '" class="table-action-btn" style="background: #8b5cf6; color: white;">Sizes</a> ';
        $rowsHtml .= '<a href="colors/index.php?order_id=' . $row['id'] . '" class="table-action-btn" style="background: #10b981; color: white;">Colors</a> ';
        $rowsHtml .= '<a href="delete.php?id=' . $row['id'] . '" class="table-action-btn danger" onclick="return confirm(\'Are you sure you want to delete this order?\')">Delete</a>';
        $rowsHtml .= '</td>';
        $rowsHtml .= '</tr>';
    }
}

layout_start('Orders');
render_table('Orders Table', 'create.php', 'Add Order', 
    ['Order', 'Type', 'Delivery Date', 'Total Amount', 'Status', 'Action'], 
    $rowsHtml, '📦', 'No orders found');
layout_end();
?>
