<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$order_id = intval($_POST['order_id'] ?? 0);
$department_id = intval($_POST['department_id'] ?? 0);
$date = $_POST['date'] ?? '';
$quantity_produced = intval($_POST['quantity_produced'] ?? 0);
$quantity_rejected = intval($_POST['quantity_rejected'] ?? 0);
$notes = trim($_POST['notes'] ?? '');
$created_by = $_SESSION['user_id'] ?? null;

if (empty($order_id) || empty($department_id) || empty($date)) {
    header("Location: create.php?error=Order, Department and Date are required");
    exit;
}

$stmt = $conn->prepare("INSERT INTO production_entries (order_id, department_id, date, quantity_produced, quantity_rejected, notes, created_by) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("iisiiis", $order_id, $department_id, $date, $quantity_produced, $quantity_rejected, $notes, $created_by);
$stmt->execute();
$stmt->close();

header("Location: index.php?success=Production entry created successfully");
exit;
?>

