<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$id = $_GET['id'] ?? 0;
$order_id = $_GET['order_id'] ?? 0;

if ($id > 0 && $order_id > 0) {
    $stmt = $conn->prepare("DELETE FROM order_sizes WHERE id = ? AND order_id = ?");
    $stmt->bind_param("ii", $id, $order_id);
    $stmt->execute();
    $stmt->close();
}

header("Location: index.php?order_id=" . $order_id . "&success=Size deleted successfully");
exit;
?>

