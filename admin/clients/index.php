<?php
include('../../middleware/auth_check.php');
include('../../config/db.php');
include('../../includes/layout.php');
include('../../includes/components.php');

$result = $conn->query("SELECT * FROM clients ORDER BY id DESC");

$rowsHtml = '';
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $rowsHtml .= '<tr>';
        $rowsHtml .= table_row_user($row['name'], $row['client_type'] ?? 'N/A');
        $rowsHtml .= '<td><span class="table-date">' . htmlspecialchars($row['email'] ?? 'N/A') . '</span></td>';
        $rowsHtml .= '<td><span class="table-date">' . htmlspecialchars($row['phone'] ?? 'N/A') . '</span></td>';
        $rowsHtml .= '<td><span class="table-date">' . htmlspecialchars($row['gstin'] ?? 'N/A') . '</span></td>';
        $rowsHtml .= table_status_badge($row['status']);
        $rowsHtml .= '<td>';
        $rowsHtml .= '<a href="edit.php?id=' . $row['id'] . '" class="table-action-btn">Edit</a> ';
        $rowsHtml .= '<a href="contacts/index.php?client_id=' . $row['id'] . '" class="table-action-btn" style="background: #3b82f6; color: white;">Contacts</a> ';
        $rowsHtml .= '<a href="documents/index.php?client_id=' . $row['id'] . '" class="table-action-btn" style="background: #10b981; color: white;">Documents</a> ';
        $rowsHtml .= '<a href="delete.php?id=' . $row['id'] . '" class="table-action-btn danger" onclick="return confirm(\'Are you sure you want to delete this client?\')">Delete</a>';
        $rowsHtml .= '</td>';
        $rowsHtml .= '</tr>';
    }
}

layout_start('Clients');
render_table('Clients Table', 'create.php', 'Add Client', 
    ['Client', 'Email', 'Phone', 'GSTIN', 'Status', 'Action'], 
    $rowsHtml, '🏢', 'No clients found');
layout_end();
?>

