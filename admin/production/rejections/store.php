<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$production_entry_id = intval($_POST['production_entry_id'] ?? 0);
$rejection_reason = trim($_POST['rejection_reason'] ?? '');
$quantity = intval($_POST['quantity'] ?? 0);

if (empty($rejection_reason) || empty($production_entry_id)) {
    header("Location: create.php?production_entry_id=" . $production_entry_id . "&error=Rejection reason is required");
    exit;
}

$stmt = $conn->prepare("INSERT INTO rejection_logs (production_entry_id, rejection_reason, quantity) VALUES (?, ?, ?)");
$stmt->bind_param("isi", $production_entry_id, $rejection_reason, $quantity);
$stmt->execute();
$stmt->close();

header("Location: index.php?production_entry_id=" . $production_entry_id . "&success=Rejection log created successfully");
exit;
?>

