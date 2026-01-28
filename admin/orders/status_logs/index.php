<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

$order_id = $_GET['order_id'] ?? 0;

if (empty($order_id)) {
    header("Location: ../../index.php?error=Order ID is required");
    exit;
}

// Get order info
$orderStmt = $conn->prepare("SELECT order_no FROM orders WHERE id = ?");
$orderStmt->bind_param("i", $order_id);
$orderStmt->execute();
$orderResult = $orderStmt->get_result();
$order = $orderResult->fetch_assoc();
$orderStmt->close();

$result = $conn->query("
    SELECT osl.*, 
           o.order_no,
           os.name as status_name,
           os.color as status_color,
           u.username as changed_by_name
    FROM order_status_logs osl
    LEFT JOIN orders o ON osl.order_id = o.id
    LEFT JOIN order_statuses os ON osl.status_id = os.id
    LEFT JOIN users u ON osl.changed_by = u.id
    WHERE osl.order_id = $order_id
    ORDER BY osl.created_at DESC
");

$rowsHtml = '';
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $statusColor = $row['status_color'] ?? '#6b7280';
        $rowsHtml .= '<tr>';
        $rowsHtml .= '<td><span class="status-badge" style="background-color: ' . htmlspecialchars($statusColor) . ';">' . htmlspecialchars($row['status_name'] ?? 'N/A') . '</span></td>';
        $rowsHtml .= '<td><span class="table-date">' . htmlspecialchars($row['changed_by_name'] ?? 'System') . '</span></td>';
        $rowsHtml .= '<td><span class="table-date">' . htmlspecialchars($row['notes'] ?? 'N/A') . '</span></td>';
        $rowsHtml .= table_date($row['created_at'] ?? 'now');
        $rowsHtml .= '<td>';
        $rowsHtml .= '<a href="delete.php?order_id=' . $order_id . '&id=' . $row['id'] . '" class="table-action-btn danger" onclick="return confirm(\'Are you sure you want to delete this log entry?\')">Delete</a>';
        $rowsHtml .= '</td>';
        $rowsHtml .= '</tr>';
    }
}

layout_start('Order Status Logs - ' . ($order['order_no'] ?? ''));
echo '<div style="margin-bottom: 20px;"><a href="../../index.php" class="btn-secondary">← Back to Orders</a></div>';
render_table('Status Logs for Order: ' . htmlspecialchars($order['order_no'] ?? 'Order'), '', '', 
    ['Status', 'Changed By', 'Notes', 'Date', 'Action'], 
    $rowsHtml, '📋', 'No status logs found');
layout_end();
?>

