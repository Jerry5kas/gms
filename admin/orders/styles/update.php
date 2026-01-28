<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$id = $_POST['id'] ?? 0;
$order_id = intval($_POST['order_id'] ?? 0);
$style_name = trim($_POST['style_name'] ?? '');
$style_code = trim($_POST['style_code'] ?? '');
$quantity = intval($_POST['quantity'] ?? 0);

if (empty($style_name) || empty($id) || empty($order_id)) {
    header("Location: edit.php?id=" . $id . "&order_id=" . $order_id . "&error=Style name is required");
    exit;
}

$stmt = $conn->prepare("UPDATE order_styles SET style_name = ?, style_code = ?, quantity = ? WHERE id = ? AND order_id = ?");
$stmt->bind_param("ssiii", $style_name, $style_code, $quantity, $id, $order_id);
$stmt->execute();
$stmt->close();

header("Location: index.php?order_id=" . $order_id . "&success=Style updated successfully");
exit;
?>

