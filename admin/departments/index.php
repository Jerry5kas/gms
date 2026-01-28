<?php
include('../../middleware/auth_check.php');
include('../../config/db.php');
include('../../includes/layout.php');
include('../../includes/components.php');

$result = $conn->query("SELECT * FROM departments ORDER BY id DESC");

$rowsHtml = '';
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $rowsHtml .= '<tr>';
        $rowsHtml .= table_row_user($row['name'], 'ID: ' . $row['id']);
        $rowsHtml .= '<td><span class="table-date">' . htmlspecialchars($row['description'] ?? 'N/A') . '</span></td>';
        $rowsHtml .= table_status_badge($row['status']);
        $rowsHtml .= table_date($row['created_at'] ?? 'now');
        $rowsHtml .= table_actions('edit.php?id=' . $row['id'], 'delete.php?id=' . $row['id'], 'Are you sure you want to delete this department?');
        $rowsHtml .= '</tr>';
    }
}

layout_start('Departments');
render_table('Departments Table', 'create.php', 'Add Department', 
    ['Department', 'Description', 'Status', 'Created', 'Action'], 
    $rowsHtml, '🏢', 'No departments found');
layout_end();
?>
