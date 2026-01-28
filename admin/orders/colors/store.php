<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$order_id = intval($_POST['order_id'] ?? 0);
$color_name = trim($_POST['color_name'] ?? '');
$color_code = trim($_POST['color_code'] ?? '');
$quantity = intval($_POST['quantity'] ?? 0);

if (empty($color_name) || empty($order_id)) {
    header("Location: create.php?order_id=" . $order_id . "&error=Color name is required");
    exit;
}

$stmt = $conn->prepare("INSERT INTO order_colors (order_id, color_name, color_code, quantity) VALUES (?, ?, ?, ?)");
$stmt->bind_param("issi", $order_id, $color_name, $color_code, $quantity);
$stmt->execute();
$stmt->close();

header("Location: index.php?order_id=" . $order_id . "&success=Color created successfully");
exit;
?>

