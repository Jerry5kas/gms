<?php
include('../../middleware/auth_check.php');
include('../../config/db.php');

$id = $_POST['id'] ?? 0;
$order_no = trim($_POST['order_no'] ?? '');
$client_id = !empty($_POST['client_id']) ? intval($_POST['client_id']) : null;
$order_type = trim($_POST['order_type'] ?? '');
$delivery_date = !empty($_POST['delivery_date']) ? $_POST['delivery_date'] : null;
$total_amount = floatval($_POST['total_amount'] ?? 0);
$status_id = !empty($_POST['status_id']) ? intval($_POST['status_id']) : null;

if (empty($order_no) || empty($id)) {
    header("Location: edit.php?id=" . $id . "&error=Order number is required");
    exit;
}

// Get old status to check if it changed
$oldStmt = $conn->prepare("SELECT status_id FROM orders WHERE id = ?");
$oldStmt->bind_param("i", $id);
$oldStmt->execute();
$oldResult = $oldStmt->get_result();
$oldRow = $oldResult->fetch_assoc();
$oldStmt->close();

$stmt = $conn->prepare("UPDATE orders SET order_no = ?, client_id = ?, order_type = ?, delivery_date = ?, total_amount = ?, status_id = ? WHERE id = ?");
$stmt->bind_param("sissdii", $order_no, $client_id, $order_type, $delivery_date, $total_amount, $status_id, $id);
$stmt->execute();
$stmt->close();

// Log status change if status changed
if ($status_id && $oldRow['status_id'] != $status_id && isset($_SESSION['user_id'])) {
    $logStmt = $conn->prepare("INSERT INTO order_status_logs (order_id, status_id, changed_by, notes) VALUES (?, ?, ?, ?)");
    $notes = "Status updated";
    $logStmt->bind_param("iiis", $id, $status_id, $_SESSION['user_id'], $notes);
    $logStmt->execute();
    $logStmt->close();
}

header("Location: index.php?success=Order updated successfully");
exit;
?>

