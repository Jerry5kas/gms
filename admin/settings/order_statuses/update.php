<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$id = $_POST['id'] ?? 0;
$name = trim($_POST['name'] ?? '');
$color = $_POST['color'] ?? '#64748b';
$sequence = intval($_POST['sequence'] ?? 0);
$status = isset($_POST['status']) ? 1 : 0;

if (empty($name) || empty($id)) {
    header("Location: edit.php?id=" . $id . "&error=Name is required");
    exit;
}

$stmt = $conn->prepare("UPDATE order_statuses SET name = ?, color = ?, sequence = ?, status = ? WHERE id = ?");
$stmt->bind_param("ssiii", $name, $color, $sequence, $status, $id);
$stmt->execute();
$stmt->close();

header("Location: index.php?success=Order status updated successfully");
exit;
?>

