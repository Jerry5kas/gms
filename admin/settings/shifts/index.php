<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

$result = $conn->query("SELECT * FROM shifts ORDER BY id DESC");

$rowsHtml = '';
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $startTime = date('H:i', strtotime($row['start_time']));
        $endTime = date('H:i', strtotime($row['end_time']));
        $rowsHtml .= '<tr>';
        $rowsHtml .= table_row_user($row['name'], 'ID: ' . $row['id']);
        $rowsHtml .= '<td><span class="table-date">' . $startTime . ' - ' . $endTime . '</span></td>';
        $rowsHtml .= table_status_badge($row['status']);
        $rowsHtml .= table_actions('edit.php?id=' . $row['id'], 'delete.php?id=' . $row['id']);
        $rowsHtml .= '</tr>';
    }
}

layout_start('Shifts');
render_table('Shifts Table', 'create.php', 'Add Shift', 
    ['Shift', 'Timing', 'Status', 'Action'], 
    $rowsHtml, '⏰', 'No shifts found');
layout_end();
?>

