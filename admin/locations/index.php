<?php
include('../../middleware/auth_check.php');
include('../../config/db.php');
include('../../includes/layout.php');
include('../../includes/components.php');

$result = $conn->query("SELECT * FROM locations ORDER BY id DESC");

$rowsHtml = '';
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $rowsHtml .= '<tr>';
        $rowsHtml .= table_row_user($row['name'], 'ID: ' . $row['id']);
        $rowsHtml .= table_status_badge($row['status']);
        $rowsHtml .= table_date($row['created_at'] ?? 'now');
        $rowsHtml .= table_actions('edit.php?id=' . $row['id'], 'delete.php?id=' . $row['id'], 'Are you sure you want to delete this location?');
        $rowsHtml .= '</tr>';
    }
}

layout_start('Locations');
render_table('Locations Table', 'create.php', 'Add Location', 
    ['Location', 'Status', 'Created', 'Action'], 
    $rowsHtml, '📍', 'No locations found');
layout_end();
?>
