<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$id = $_GET['id'] ?? 0;
$production_entry_id = $_GET['production_entry_id'] ?? 0;

if ($id > 0 && $production_entry_id > 0) {
    $stmt = $conn->prepare("DELETE FROM rejection_logs WHERE id = ? AND production_entry_id = ?");
    $stmt->bind_param("ii", $id, $production_entry_id);
    $stmt->execute();
    $stmt->close();
}

header("Location: index.php?production_entry_id=" . $production_entry_id . "&success=Rejection log deleted successfully");
exit;
?>

