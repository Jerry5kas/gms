<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

$production_entry_id = $_GET['production_entry_id'] ?? 0;

if (empty($production_entry_id)) {
    header("Location: ../entries/index.php?error=Production Entry ID is required");
    exit;
}

// Get production entry info
$entryStmt = $conn->prepare("
    SELECT pe.*, o.order_no, d.name as department_name
    FROM production_entries pe
    LEFT JOIN orders o ON pe.order_id = o.id
    LEFT JOIN departments d ON pe.department_id = d.id
    WHERE pe.id = ?
");
$entryStmt->bind_param("i", $production_entry_id);
$entryStmt->execute();
$entryResult = $entryStmt->get_result();
$entry = $entryResult->fetch_assoc();
$entryStmt->close();

$result = $conn->query("
    SELECT rl.*
    FROM rejection_logs rl
    WHERE rl.production_entry_id = $production_entry_id
    ORDER BY rl.id DESC
");

$rowsHtml = '';
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $rowsHtml .= '<tr>';
        $rowsHtml .= table_row_user($row['rejection_reason'], 'Quantity: ' . $row['quantity']);
        $rowsHtml .= '<td><span class="table-date" style="color: #ef4444;">' . number_format($row['quantity']) . '</span></td>';
        $rowsHtml .= table_date($row['created_at'] ?? 'now');
        $rowsHtml .= table_actions('edit.php?production_entry_id=' . $production_entry_id . '&id=' . $row['id'], 'delete.php?production_entry_id=' . $production_entry_id . '&id=' . $row['id'], 'Are you sure you want to delete this rejection log?');
        $rowsHtml .= '</tr>';
    }
}

$entryInfo = ($entry['order_no'] ?? 'N/A') . ' - ' . ($entry['department_name'] ?? 'N/A') . ' (' . date('d/m/Y', strtotime($entry['date'])) . ')';

layout_start('Rejection Logs - ' . ($entry['order_no'] ?? ''));
echo '<div style="margin-bottom: 20px;"><a href="../entries/index.php" class="btn-secondary">← Back to Production Entries</a></div>';
render_table('Rejection Logs for: ' . htmlspecialchars($entryInfo), 'create.php?production_entry_id=' . $production_entry_id, 'Add Rejection Log', 
    ['Rejection Reason', 'Quantity', 'Created', 'Action'], 
    $rowsHtml, '❌', 'No rejection logs found');
layout_end();
?>

