<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$id = $_POST['id'] ?? 0;
$order_id = intval($_POST['order_id'] ?? 0);
$color_name = trim($_POST['color_name'] ?? '');
$color_code = trim($_POST['color_code'] ?? '');
$quantity = intval($_POST['quantity'] ?? 0);

if (empty($color_name) || empty($id) || empty($order_id)) {
    header("Location: edit.php?id=" . $id . "&order_id=" . $order_id . "&error=Color name is required");
    exit;
}

$stmt = $conn->prepare("UPDATE order_colors SET color_name = ?, color_code = ?, quantity = ? WHERE id = ? AND order_id = ?");
$stmt->bind_param("ssiii", $color_name, $color_code, $quantity, $id, $order_id);
$stmt->execute();
$stmt->close();

header("Location: index.php?order_id=" . $order_id . "&success=Color updated successfully");
exit;
?>

