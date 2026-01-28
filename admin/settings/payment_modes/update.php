<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$id = $_POST['id'] ?? 0;
$name = trim($_POST['name'] ?? '');
$status = isset($_POST['status']) ? 1 : 0;

if (empty($name) || empty($id)) {
    header("Location: edit.php?id=" . $id . "&error=Name is required");
    exit;
}

$stmt = $conn->prepare("UPDATE payment_modes SET name = ?, status = ? WHERE id = ?");
$stmt->bind_param("sii", $name, $status, $id);
$stmt->execute();
$stmt->close();

header("Location: index.php?success=Payment mode updated successfully");
exit;
?>

