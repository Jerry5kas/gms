<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

$id = $_GET['id'] ?? 0;
$order_id = $_GET['order_id'] ?? 0;

if (empty($id) || empty($order_id)) {
    header("Location: ../../index.php?error=Invalid parameters");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM order_styles WHERE id = ? AND order_id = ?");
$stmt->bind_param("ii", $id, $order_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if (!$row) {
    header("Location: index.php?order_id=" . $order_id . "&error=Style not found");
    exit;
}

// Get order info
$orderStmt = $conn->prepare("SELECT order_no FROM orders WHERE id = ?");
$orderStmt->bind_param("i", $order_id);
$orderStmt->execute();
$orderResult = $orderStmt->get_result();
$order = $orderResult->fetch_assoc();
$orderStmt->close();

layout_start('Edit Style - ' . ($order['order_no'] ?? ''));
echo '<div style="margin-bottom: 20px;"><a href="index.php?order_id=' . $order_id . '" class="btn-secondary">← Back to Styles</a></div>';
render_form('update.php');
echo '<input type="hidden" name="id" value="' . $row['id'] . '">';
echo '<input type="hidden" name="order_id" value="' . $order_id . '">';
form_field('Style Name', 'style_name', 'text', $row['style_name'], true);
form_field('Style Code', 'style_code', 'text', $row['style_code'] ?? '', false, ['placeholder' => 'STYLE-001']);
form_field('Quantity', 'quantity', 'number', $row['quantity'], false, ['min' => 0]);
form_buttons('Update Style', 'index.php?order_id=' . $order_id);
render_form_end();
layout_end();
?>

