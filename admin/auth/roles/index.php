<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

$result = $conn->query("SELECT * FROM roles ORDER BY id DESC");

$rowsHtml = '';
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $rowsHtml .= '<tr>';
        $rowsHtml .= table_row_user($row['name'], 'ID: ' . $row['id']);
        $rowsHtml .= '<td><span class="table-date">' . htmlspecialchars($row['description'] ?? 'N/A') . '</span></td>';
        $rowsHtml .= table_status_badge($row['status']);
        $rowsHtml .= table_actions('edit.php?id=' . $row['id'], 'delete.php?id=' . $row['id']);
        $rowsHtml .= '</tr>';
    }
}

layout_start('Roles');
render_table('Roles Table', 'create.php', 'Add Role', 
    ['Role', 'Description', 'Status', 'Action'], 
    $rowsHtml, '👤', 'No roles found');
layout_end();
?>

