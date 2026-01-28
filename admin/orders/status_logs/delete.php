<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$id = $_GET['id'] ?? 0;
$order_id = $_GET['order_id'] ?? 0;

if ($id > 0 && $order_id > 0) {
    $stmt = $conn->prepare("DELETE FROM order_status_logs WHERE id = ? AND order_id = ?");
    $stmt->bind_param("ii", $id, $order_id);
    $stmt->execute();
    $stmt->close();
}

header("Location: index.php?order_id=" . $order_id . "&success=Status log deleted successfully");
exit;
?>

