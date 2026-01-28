<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

$client_id = $_GET['client_id'] ?? 0;

// If no client_id, show client selection
if (empty($client_id)) {
    $clients = $conn->query("SELECT id, name, client_type FROM clients WHERE status = 1 ORDER BY name");
    
    layout_start('Client Contacts');
    echo '<div class="table-container">';
    echo '<h2 style="margin-bottom: 20px;">Select a Client to View Contacts</h2>';
    
    if ($clients && $clients->num_rows > 0) {
        echo '<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 15px;">';
        while($client = $clients->fetch_assoc()) {
            echo '<a href="index.php?client_id=' . $client['id'] . '" style="display: block; padding: 20px; border: 1px solid #d1d5db; border-radius: 8px; text-decoration: none; color: inherit; transition: all 0.2s;">';
            echo '<div style="font-weight: 600; margin-bottom: 5px;">' . htmlspecialchars($client['name']) . '</div>';
            echo '<div style="color: #64748b; font-size: 14px;">' . htmlspecialchars($client['client_type'] ?? 'N/A') . '</div>';
            echo '</a>';
        }
        echo '</div>';
    } else {
        echo '<p>No active clients found. <a href="../../index.php">Add a client first</a></p>';
    }
    
    echo '</div>';
    layout_end();
    exit;
}

// Get client info
$clientStmt = $conn->prepare("SELECT name FROM clients WHERE id = ?");
$clientStmt->bind_param("i", $client_id);
$clientStmt->execute();
$clientResult = $clientStmt->get_result();
$client = $clientResult->fetch_assoc();
$clientStmt->close();

$result = $conn->query("
    SELECT cc.*, c.name as client_name
    FROM client_contacts cc
    LEFT JOIN clients c ON cc.client_id = c.id
    WHERE cc.client_id = $client_id
    ORDER BY cc.id DESC
");

$rowsHtml = '';
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $rowsHtml .= '<tr>';
        $rowsHtml .= table_row_user($row['name'], $row['designation'] ?? 'N/A');
        $rowsHtml .= '<td><span class="table-date">' . htmlspecialchars($row['email'] ?? 'N/A') . '</span></td>';
        $rowsHtml .= '<td><span class="table-date">' . htmlspecialchars($row['phone'] ?? 'N/A') . '</span></td>';
        $rowsHtml .= table_status_badge($row['status']);
        $rowsHtml .= table_actions('edit.php?client_id=' . $client_id . '&id=' . $row['id'], 'delete.php?client_id=' . $client_id . '&id=' . $row['id'], 'Are you sure you want to delete this contact?');
        $rowsHtml .= '</tr>';
    }
}

layout_start('Client Contacts - ' . ($client['name'] ?? ''));
echo '<div style="margin-bottom: 20px;"><a href="../../index.php" class="btn-secondary">← Back to Clients</a></div>';
render_table('Contacts for ' . htmlspecialchars($client['name'] ?? 'Client'), 'create.php?client_id=' . $client_id, 'Add Contact', 
    ['Contact', 'Email', 'Phone', 'Status', 'Action'], 
    $rowsHtml, '📞', 'No contacts found');
layout_end();
?>

