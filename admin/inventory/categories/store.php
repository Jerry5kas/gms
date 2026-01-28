<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$name = trim($_POST['name'] ?? '');
$description = trim($_POST['description'] ?? '');
$status = isset($_POST['status']) ? 1 : 0;

if (empty($name)) {
    header("Location: create.php?error=Category name is required");
    exit;
}

$stmt = $conn->prepare("INSERT INTO inventory_categories (name, description, status) VALUES (?, ?, ?)");
$stmt->bind_param("ssi", $name, $description, $status);
$stmt->execute();
$stmt->close();

header("Location: index.php?success=Category created successfully");
exit;
?>

