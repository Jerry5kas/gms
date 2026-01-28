<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$id = $_POST['id'] ?? 0;
$order_id = intval($_POST['order_id'] ?? 0);
$size_name = trim($_POST['size_name'] ?? '');
$quantity = intval($_POST['quantity'] ?? 0);

if (empty($size_name) || empty($id) || empty($order_id)) {
    header("Location: edit.php?id=" . $id . "&order_id=" . $order_id . "&error=Size name is required");
    exit;
}

$stmt = $conn->prepare("UPDATE order_sizes SET size_name = ?, quantity = ? WHERE id = ? AND order_id = ?");
$stmt->bind_param("siii", $size_name, $quantity, $id, $order_id);
$stmt->execute();
$stmt->close();

header("Location: index.php?order_id=" . $order_id . "&success=Size updated successfully");
exit;
?>

