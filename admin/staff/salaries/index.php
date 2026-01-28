<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

$result = $conn->query("
    SELECT sal.*, 
           s.name as staff_name,
           s.employee_id,
           st.name as salary_type_name
    FROM salaries sal
    LEFT JOIN staff s ON sal.staff_id = s.id
    LEFT JOIN salary_types st ON sal.salary_type_id = st.id
    ORDER BY sal.year DESC, sal.month DESC, sal.id DESC
");

$rowsHtml = '';
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $monthName = date('F', mktime(0, 0, 0, $row['month'], 1));
        $rowsHtml .= '<tr>';
        $rowsHtml .= table_row_user($row['staff_name'] ?? 'N/A', $row['employee_id'] ?? '');
        $rowsHtml .= '<td><span class="table-date">' . $monthName . ' ' . $row['year'] . '</span></td>';
        $rowsHtml .= '<td><span class="table-date">' . htmlspecialchars($row['salary_type_name'] ?? 'N/A') . '</span></td>';
        $rowsHtml .= '<td><span class="table-date">₹' . number_format($row['basic_salary'], 2) . '</span></td>';
        $rowsHtml .= '<td><span class="table-date">₹' . number_format($row['allowances'], 2) . '</span></td>';
        $rowsHtml .= '<td><span class="table-date">₹' . number_format($row['deductions'], 2) . '</span></td>';
        $rowsHtml .= '<td><span class="table-date"><strong>₹' . number_format($row['net_salary'], 2) . '</strong></span></td>';
        $rowsHtml .= table_status_badge($row['status']);
        $rowsHtml .= table_actions('edit.php?id=' . $row['id'], 'delete.php?id=' . $row['id'], 'Are you sure you want to delete this salary record?');
        $rowsHtml .= '</tr>';
    }
}

layout_start('Salaries');
render_table('Salary Records', 'create.php', 'Add Salary', 
    ['Staff', 'Period', 'Salary Type', 'Basic', 'Allowances', 'Deductions', 'Net Salary', 'Status', 'Action'], 
    $rowsHtml, '💰', 'No salary records found');
layout_end();
?>

