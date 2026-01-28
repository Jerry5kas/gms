<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$id = $_POST['id'] ?? 0;
$order_id = intval($_POST['order_id'] ?? 0);
$department_id = intval($_POST['department_id'] ?? 0);
$date = $_POST['date'] ?? '';
$quantity_produced = intval($_POST['quantity_produced'] ?? 0);
$quantity_rejected = intval($_POST['quantity_rejected'] ?? 0);
$notes = trim($_POST['notes'] ?? '');

if (empty($order_id) || empty($department_id) || empty($date) || empty($id)) {
    header("Location: edit.php?id=" . $id . "&error=Order, Department and Date are required");
    exit;
}

$stmt = $conn->prepare("UPDATE production_entries SET order_id = ?, department_id = ?, date = ?, quantity_produced = ?, quantity_rejected = ?, notes = ? WHERE id = ?");
$stmt->bind_param("iisiiis", $order_id, $department_id, $date, $quantity_produced, $quantity_rejected, $notes, $id);
$stmt->execute();
$stmt->close();

header("Location: index.php?success=Production entry updated successfully");
exit;
?>

