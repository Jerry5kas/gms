<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$order_id = intval($_POST['order_id'] ?? 0);
$department_id = intval($_POST['department_id'] ?? 0);
$target_date = $_POST['target_date'] ?? '';
$target_quantity = intval($_POST['target_quantity'] ?? 0);

if (empty($order_id) || empty($department_id) || empty($target_date)) {
    header("Location: create.php?error=Order, Department and Target Date are required");
    exit;
}

$stmt = $conn->prepare("INSERT INTO production_targets (order_id, department_id, target_date, target_quantity) VALUES (?, ?, ?, ?)");
$stmt->bind_param("iisi", $order_id, $department_id, $target_date, $target_quantity);
$stmt->execute();
$stmt->close();

header("Location: index.php?success=Production target created successfully");
exit;
?>

