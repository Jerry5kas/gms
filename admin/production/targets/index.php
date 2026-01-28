<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

$result = $conn->query("
    SELECT pt.*, 
           o.order_no,
           d.name as department_name
    FROM production_targets pt
    LEFT JOIN orders o ON pt.order_id = o.id
    LEFT JOIN departments d ON pt.department_id = d.id
    ORDER BY pt.target_date DESC, pt.id DESC
");

$rowsHtml = '';
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $rowsHtml .= '<tr>';
        $rowsHtml .= table_row_user($row['order_no'] ?? 'N/A', $row['department_name'] ?? 'N/A');
        $rowsHtml .= '<td><span class="table-date">' . date('d/m/Y', strtotime($row['target_date'])) . '</span></td>';
        $rowsHtml .= '<td><span class="table-date">' . number_format($row['target_quantity']) . '</span></td>';
        $rowsHtml .= table_date($row['created_at'] ?? 'now');
        $rowsHtml .= table_actions('edit.php?id=' . $row['id'], 'delete.php?id=' . $row['id'], 'Are you sure you want to delete this production target?');
        $rowsHtml .= '</tr>';
    }
}

layout_start('Production Targets');
render_table('Production Targets', 'create.php', 'Add Production Target', 
    ['Order/Department', 'Target Date', 'Target Quantity', 'Created', 'Action'], 
    $rowsHtml, '🎯', 'No production targets found');
layout_end();
?>

