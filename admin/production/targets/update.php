<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$id = $_POST['id'] ?? 0;
$order_id = intval($_POST['order_id'] ?? 0);
$department_id = intval($_POST['department_id'] ?? 0);
$target_date = $_POST['target_date'] ?? '';
$target_quantity = intval($_POST['target_quantity'] ?? 0);

if (empty($order_id) || empty($department_id) || empty($target_date) || empty($id)) {
    header("Location: edit.php?id=" . $id . "&error=Order, Department and Target Date are required");
    exit;
}

$stmt = $conn->prepare("UPDATE production_targets SET order_id = ?, department_id = ?, target_date = ?, target_quantity = ? WHERE id = ?");
$stmt->bind_param("iisii", $order_id, $department_id, $target_date, $target_quantity, $id);
$stmt->execute();
$stmt->close();

header("Location: index.php?success=Production target updated successfully");
exit;
?>

