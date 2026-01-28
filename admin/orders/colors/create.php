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

layout_start('Add Color - ' . ($order['order_no'] ?? ''));
echo '<div style="margin-bottom: 20px;"><a href="index.php?order_id=' . $order_id . '" class="btn-secondary">← Back to Colors</a></div>';
render_form('store.php');
echo '<input type="hidden" name="order_id" value="' . $order_id . '">';
form_field('Color Name', 'color_name', 'text', '', true, ['placeholder' => 'Red, Blue, Black, etc.']);
form_field('Color Code', 'color_code', 'text', '', false, ['placeholder' => '#FF0000 or RGB code']);
form_field('Quantity', 'quantity', 'number', '0', false, ['min' => 0]);
form_buttons('Save Color', 'index.php?order_id=' . $order_id);
render_form_end();
layout_end();
?>

