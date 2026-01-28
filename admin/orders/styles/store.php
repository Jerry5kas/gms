<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$order_id = intval($_POST['order_id'] ?? 0);
$style_name = trim($_POST['style_name'] ?? '');
$style_code = trim($_POST['style_code'] ?? '');
$quantity = intval($_POST['quantity'] ?? 0);

if (empty($style_name) || empty($order_id)) {
    header("Location: create.php?order_id=" . $order_id . "&error=Style name is required");
    exit;
}

$stmt = $conn->prepare("INSERT INTO order_styles (order_id, style_name, style_code, quantity) VALUES (?, ?, ?, ?)");
$stmt->bind_param("issi", $order_id, $style_name, $style_code, $quantity);
$stmt->execute();
$stmt->close();

header("Location: index.php?order_id=" . $order_id . "&success=Style created successfully");
exit;
?>

