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
    SELECT oc.*, o.order_no
    FROM order_colors oc
    LEFT JOIN orders o ON oc.order_id = o.id
    WHERE oc.order_id = $order_id
    ORDER BY oc.id DESC
");

$rowsHtml = '';
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $colorCode = $row['color_code'] ?? '#000000';
        $rowsHtml .= '<tr>';
        $rowsHtml .= '<td>';
        $rowsHtml .= '<div class="table-cell-user">';
        $rowsHtml .= '<div style="width: 30px; height: 30px; border-radius: 50%; background-color: ' . htmlspecialchars($colorCode) . '; border: 2px solid #d1d5db; margin-right: 10px;"></div>';
        $rowsHtml .= '<div class="table-user-info">';
        $rowsHtml .= '<div class="table-user-name">' . htmlspecialchars($row['color_name']) . '</div>';
        $rowsHtml .= '<div class="table-user-email">' . htmlspecialchars($row['color_code'] ?? 'N/A') . '</div>';
        $rowsHtml .= '</div></div></td>';
        $rowsHtml .= '<td><span class="table-date">' . number_format($row['quantity']) . '</span></td>';
        $rowsHtml .= table_date($row['created_at'] ?? 'now');
        $rowsHtml .= table_actions('edit.php?order_id=' . $order_id . '&id=' . $row['id'], 'delete.php?order_id=' . $order_id . '&id=' . $row['id'], 'Are you sure you want to delete this color?');
        $rowsHtml .= '</tr>';
    }
}

layout_start('Order Colors - ' . ($order['order_no'] ?? ''));
echo '<div style="margin-bottom: 20px;"><a href="../../index.php" class="btn-secondary">← Back to Orders</a></div>';
render_table('Colors for Order: ' . htmlspecialchars($order['order_no'] ?? 'Order'), 'create.php?order_id=' . $order_id, 'Add Color', 
    ['Color', 'Quantity', 'Created', 'Action'], 
    $rowsHtml, '🎨', 'No colors found');
layout_end();
?>

