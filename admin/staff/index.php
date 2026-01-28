<?php
include('../../middleware/auth_check.php');
include('../../config/db.php');
include('../../includes/layout.php');
include('../../includes/components.php');

$result = $conn->query("
    SELECT s.*, 
           d.name as department_name,
           des.name as designation_name,
           sh.name as shift_name,
           st.name as salary_type_name,
           l.name as location_name
    FROM staff s
    LEFT JOIN departments d ON s.department_id = d.id
    LEFT JOIN designations des ON s.designation_id = des.id
    LEFT JOIN shifts sh ON s.shift_id = sh.id
    LEFT JOIN salary_types st ON s.salary_type_id = st.id
    LEFT JOIN locations l ON s.location_id = l.id
    ORDER BY s.id DESC
");

$rowsHtml = '';
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $rowsHtml .= '<tr>';
        $rowsHtml .= table_row_user($row['name'], $row['employee_id']);
        $rowsHtml .= '<td><span class="table-date">' . htmlspecialchars($row['department_name'] ?? 'N/A') . '</span></td>';
        $rowsHtml .= '<td><span class="table-date">' . htmlspecialchars($row['designation_name'] ?? 'N/A') . '</span></td>';
        $rowsHtml .= '<td><span class="table-date">' . htmlspecialchars($row['phone'] ?? 'N/A') . '</span></td>';
        $rowsHtml .= table_status_badge($row['status']);
        $rowsHtml .= table_actions('edit.php?id=' . $row['id'], 'delete.php?id=' . $row['id'], 'Are you sure you want to delete this staff member?');
        $rowsHtml .= '</tr>';
    }
}

layout_start('Staff');
render_table('Staff Table', 'create.php', 'Add Staff', 
    ['Staff', 'Department', 'Designation', 'Phone', 'Status', 'Action'], 
    $rowsHtml, '👥', 'No staff members found');
layout_end();
?>
