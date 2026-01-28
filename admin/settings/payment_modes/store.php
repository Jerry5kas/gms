<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$name = trim($_POST['name'] ?? '');
$status = isset($_POST['status']) ? 1 : 0;

if (empty($name)) {
    header("Location: create.php?error=Name is required");
    exit;
}

$stmt = $conn->prepare("INSERT INTO payment_modes (name, status) VALUES (?, ?)");
$stmt->bind_param("si", $name, $status);
$stmt->execute();
$stmt->close();

header("Location: index.php?success=Payment mode created successfully");
exit;
?>

