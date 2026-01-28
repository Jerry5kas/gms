<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$id = $_POST['id'] ?? 0;
$production_entry_id = intval($_POST['production_entry_id'] ?? 0);
$rejection_reason = trim($_POST['rejection_reason'] ?? '');
$quantity = intval($_POST['quantity'] ?? 0);

if (empty($rejection_reason) || empty($id) || empty($production_entry_id)) {
    header("Location: edit.php?id=" . $id . "&production_entry_id=" . $production_entry_id . "&error=Rejection reason is required");
    exit;
}

$stmt = $conn->prepare("UPDATE rejection_logs SET rejection_reason = ?, quantity = ? WHERE id = ? AND production_entry_id = ?");
$stmt->bind_param("siii", $rejection_reason, $quantity, $id, $production_entry_id);
$stmt->execute();
$stmt->close();

header("Location: index.php?production_entry_id=" . $production_entry_id . "&success=Rejection log updated successfully");
exit;
?>

