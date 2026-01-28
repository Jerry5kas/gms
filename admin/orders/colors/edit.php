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

$stmt = $conn->prepare("SELECT * FROM order_colors WHERE id = ? AND order_id = ?");
$stmt->bind_param("ii", $id, $order_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if (!$row) {
    header("Location: index.php?order_id=" . $order_id . "&error=Color not found");
    exit;
}

// Get order info
$orderStmt = $conn->prepare("SELECT order_no FROM orders WHERE id = ?");
$orderStmt->bind_param("i", $order_id);
$orderStmt->execute();
$orderResult = $orderStmt->get_result();
$order = $orderResult->fetch_assoc();
$orderStmt->close();

layout_start('Edit Color - ' . ($order['order_no'] ?? ''));
echo '<div style="margin-bottom: 20px;"><a href="index.php?order_id=' . $order_id . '" class="btn-secondary">← Back to Colors</a></div>';
render_form('update.php');
echo '<input type="hidden" name="id" value="' . $row['id'] . '">';
echo '<input type="hidden" name="order_id" value="' . $order_id . '">';
form_field('Color Name', 'color_name', 'text', $row['color_name'], true, ['placeholder' => 'Red, Blue, Black, etc.']);
form_field('Color Code', 'color_code', 'text', $row['color_code'] ?? '', false, ['placeholder' => '#FF0000 or RGB code']);
form_field('Quantity', 'quantity', 'number', $row['quantity'], false, ['min' => 0]);
form_buttons('Update Color', 'index.php?order_id=' . $order_id);
render_form_end();
layout_end();
?>

