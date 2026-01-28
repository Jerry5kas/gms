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
    SELECT os.*, o.order_no
    FROM order_styles os
    LEFT JOIN orders o ON os.order_id = o.id
    WHERE os.order_id = $order_id
    ORDER BY os.id DESC
");

$rowsHtml = '';
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $rowsHtml .= '<tr>';
        $rowsHtml .= table_row_user($row['style_name'], $row['style_code'] ?? 'N/A');
        $rowsHtml .= '<td><span class="table-date">' . number_format($row['quantity']) . '</span></td>';
        $rowsHtml .= table_date($row['created_at'] ?? 'now');
        $rowsHtml .= table_actions('edit.php?order_id=' . $order_id . '&id=' . $row['id'], 'delete.php?order_id=' . $order_id . '&id=' . $row['id'], 'Are you sure you want to delete this style?');
        $rowsHtml .= '</tr>';
    }
}

layout_start('Order Styles - ' . ($order['order_no'] ?? ''));
echo '<div style="margin-bottom: 20px;"><a href="../../index.php" class="btn-secondary">← Back to Orders</a></div>';
render_table('Styles for Order: ' . htmlspecialchars($order['order_no'] ?? 'Order'), 'create.php?order_id=' . $order_id, 'Add Style', 
    ['Style', 'Quantity', 'Created', 'Action'], 
    $rowsHtml, '👕', 'No styles found');
layout_end();
?>

