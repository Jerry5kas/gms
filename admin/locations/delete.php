<?php
include('../../middleware/auth_check.php');
include('../../config/db.php');

$id = $_GET['id'] ?? 0;

if ($id > 0) {
    $stmt = $conn->prepare("DELETE FROM locations WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

header("Location: index.php?success=Location deleted successfully");
exit;
?>

