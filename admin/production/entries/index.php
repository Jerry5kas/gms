<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

$result = $conn->query("
    SELECT pe.*, 
           o.order_no,
           d.name as department_name,
           u.username as created_by_name
    FROM production_entries pe
    LEFT JOIN orders o ON pe.order_id = o.id
    LEFT JOIN departments d ON pe.department_id = d.id
    LEFT JOIN users u ON pe.created_by = u.id
    ORDER BY pe.date DESC, pe.id DESC
");

$rowsHtml = '';
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $rowsHtml .= '<tr>';
        $rowsHtml .= table_row_user($row['order_no'] ?? 'N/A', $row['department_name'] ?? 'N/A');
        $rowsHtml .= '<td><span class="table-date">' . date('d/m/Y', strtotime($row['date'])) . '</span></td>';
        $rowsHtml .= '<td><span class="table-date">' . number_format($row['quantity_produced']) . '</span></td>';
        $rowsHtml .= '<td><span class="table-date" style="color: #ef4444;">' . number_format($row['quantity_rejected']) . '</span></td>';
        $rowsHtml .= '<td><span class="table-date">' . htmlspecialchars($row['created_by_name'] ?? 'System') . '</span></td>';
        $rowsHtml .= table_date($row['created_at'] ?? 'now');
        $rowsHtml .= '<td>';
        $rowsHtml .= '<a href="edit.php?id=' . $row['id'] . '" class="table-action-btn">Edit</a> ';
        $rowsHtml .= '<a href="../rejections/index.php?production_entry_id=' . $row['id'] . '" class="table-action-btn" style="background: #ef4444; color: white;">Rejections</a> ';
        $rowsHtml .= '<a href="delete.php?id=' . $row['id'] . '" class="table-action-btn danger" onclick="return confirm(\'Are you sure you want to delete this production entry?\')">Delete</a>';
        $rowsHtml .= '</td>';
        $rowsHtml .= '</tr>';
    }
}

layout_start('Production Entries');
render_table('Production Entries', 'create.php', 'Add Production Entry', 
    ['Order/Department', 'Date', 'Produced', 'Rejected', 'Created By', 'Created', 'Action'], 
    $rowsHtml, '🏭', 'No production entries found');
layout_end();
?>

