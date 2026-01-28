<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$id = $_GET['id'] ?? 0;

if ($id > 0) {
    $stmt = $conn->prepare("DELETE FROM production_targets WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

header("Location: index.php?success=Production target deleted successfully");
exit;
?>

