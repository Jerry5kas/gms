<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

$result = $conn->query("SELECT * FROM designations ORDER BY id DESC");

// Build table rows
$rowsHtml = '';
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $rowsHtml .= '<tr>';
        $rowsHtml .= table_row_user($row['name'], 'ID: ' . $row['id']);
        $rowsHtml .= table_status_badge($row['status']);
        $rowsHtml .= table_date($row['created_at'] ?? 'now');
        $rowsHtml .= table_actions('edit.php?id=' . $row['id'], 'delete.php?id=' . $row['id'], 'Are you sure you want to delete this designation?');
        $rowsHtml .= '</tr>';
    }
}

layout_start('Designations');
render_table('Designations Table', 'create.php', 'Add Designation', 
    ['Designation', 'Status', 'Created', 'Action'], 
    $rowsHtml, '👔', 'No designations found');
layout_end();
?>

