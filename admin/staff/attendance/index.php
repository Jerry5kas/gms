<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

$result = $conn->query("
    SELECT a.*, 
           s.name as staff_name,
           s.employee_id,
           sh.name as shift_name
    FROM attendance a
    LEFT JOIN staff s ON a.staff_id = s.id
    LEFT JOIN shifts sh ON a.shift_id = sh.id
    ORDER BY a.date DESC, a.id DESC
");

$rowsHtml = '';
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $rowsHtml .= '<tr>';
        $rowsHtml .= table_row_user($row['staff_name'] ?? 'N/A', $row['employee_id'] ?? '');
        $rowsHtml .= '<td><span class="table-date">' . date('d/m/Y', strtotime($row['date'])) . '</span></td>';
        $rowsHtml .= '<td><span class="table-date">' . htmlspecialchars($row['shift_name'] ?? 'N/A') . '</span></td>';
        $rowsHtml .= '<td><span class="table-date">' . ($row['check_in'] ? date('H:i', strtotime($row['check_in'])) : 'N/A') . '</span></td>';
        $rowsHtml .= '<td><span class="table-date">' . ($row['check_out'] ? date('H:i', strtotime($row['check_out'])) : 'N/A') . '</span></td>';
        $rowsHtml .= '<td><span class="table-date">' . number_format($row['overtime_hours'], 2) . ' hrs</span></td>';
        $rowsHtml .= table_status_badge($row['status']);
        $rowsHtml .= table_actions('edit.php?id=' . $row['id'], 'delete.php?id=' . $row['id'], 'Are you sure you want to delete this attendance record?');
        $rowsHtml .= '</tr>';
    }
}

layout_start('Attendance');
render_table('Attendance Records', 'create.php', 'Add Attendance', 
    ['Staff', 'Date', 'Shift', 'Check In', 'Check Out', 'Overtime', 'Status', 'Action'], 
    $rowsHtml, '⏰', 'No attendance records found');
layout_end();
?>

