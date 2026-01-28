<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

$result = $conn->query("SELECT * FROM order_statuses ORDER BY sequence ASC, id DESC");

$rowsHtml = '';
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $initial = strtoupper(substr($row['name'], 0, 1));
        $rowsHtml .= '<tr>';
        $rowsHtml .= '<td><div class="table-cell-user"><div class="table-avatar" style="background: ' . htmlspecialchars($row['color']) . '">' . $initial . '</div><div class="table-user-info"><div class="table-user-name">' . htmlspecialchars($row['name']) . '</div><div class="table-user-email">ID: ' . $row['id'] . '</div></div></div></td>';
        $rowsHtml .= '<td><span style="display: inline-block; width: 30px; height: 30px; border-radius: 4px; background: ' . htmlspecialchars($row['color']) . '; border: 1px solid #e2e8f0;"></span><span style="margin-left: 8px; color: #64748b; font-size: 13px;">' . htmlspecialchars($row['color']) . '</span></td>';
        $rowsHtml .= '<td><span class="table-date">' . $row['sequence'] . '</span></td>';
        $rowsHtml .= table_status_badge($row['status']);
        $rowsHtml .= table_actions('edit.php?id=' . $row['id'], 'delete.php?id=' . $row['id']);
        $rowsHtml .= '</tr>';
    }
}

layout_start('Order Statuses');
render_table('Order Statuses Table', 'create.php', 'Add Order Status', 
    ['Status', 'Color', 'Sequence', 'Status', 'Action'], 
    $rowsHtml, '📋', 'No order statuses found');
layout_end();
?>

