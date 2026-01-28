<?php
include('../../middleware/auth_check.php');
include('../../config/db.php');

$order_no = trim($_POST['order_no'] ?? '');
$client_id = !empty($_POST['client_id']) ? intval($_POST['client_id']) : null;
$order_type = trim($_POST['order_type'] ?? '');
$delivery_date = !empty($_POST['delivery_date']) ? $_POST['delivery_date'] : null;
$total_amount = floatval($_POST['total_amount'] ?? 0);
$status_id = !empty($_POST['status_id']) ? intval($_POST['status_id']) : null;

if (empty($order_no)) {
    header("Location: create.php?error=Order number is required");
    exit;
}

$stmt = $conn->prepare("INSERT INTO orders (order_no, client_id, order_type, delivery_date, total_amount, status_id) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sissdi", $order_no, $client_id, $order_type, $delivery_date, $total_amount, $status_id);
$stmt->execute();
$orderId = $conn->insert_id;
$stmt->close();

// Log status change if status_id is provided
if ($status_id && isset($_SESSION['user_id'])) {
    $logStmt = $conn->prepare("INSERT INTO order_status_logs (order_id, status_id, changed_by, notes) VALUES (?, ?, ?, ?)");
    $notes = "Order created";
    $logStmt->bind_param("iiis", $orderId, $status_id, $_SESSION['user_id'], $notes);
    $logStmt->execute();
    $logStmt->close();
}

header("Location: index.php?success=Order created successfully");
exit;
?>
