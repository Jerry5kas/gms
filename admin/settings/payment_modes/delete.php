<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$id = $_GET['id'] ?? 0;

if ($id > 0) {
    $stmt = $conn->prepare("DELETE FROM payment_modes WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

header("Location: index.php?success=Payment mode deleted successfully");
exit;
?>

