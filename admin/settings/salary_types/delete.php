<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$id = $_GET['id'] ?? 0;

if ($id > 0) {
    $stmt = $conn->prepare("DELETE FROM salary_types WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

header("Location: index.php?success=Salary type deleted successfully");
exit;
?>

