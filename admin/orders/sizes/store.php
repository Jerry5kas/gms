<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$order_id = intval($_POST['order_id'] ?? 0);
$size_name = trim($_POST['size_name'] ?? '');
$quantity = intval($_POST['quantity'] ?? 0);

if (empty($size_name) || empty($order_id)) {
    header("Location: create.php?order_id=" . $order_id . "&error=Size name is required");
    exit;
}

$stmt = $conn->prepare("INSERT INTO order_sizes (order_id, size_name, quantity) VALUES (?, ?, ?)");
$stmt->bind_param("isi", $order_id, $size_name, $quantity);
$stmt->execute();
$stmt->close();

header("Location: index.php?order_id=" . $order_id . "&success=Size created successfully");
exit;
?>

