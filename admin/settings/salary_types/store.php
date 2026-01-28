<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$name = trim($_POST['name'] ?? '');
$description = trim($_POST['description'] ?? '');
$status = isset($_POST['status']) ? 1 : 0;

if (empty($name)) {
    header("Location: create.php?error=Name is required");
    exit;
}

$stmt = $conn->prepare("INSERT INTO salary_types (name, description, status) VALUES (?, ?, ?)");
$stmt->bind_param("ssi", $name, $description, $status);
$stmt->execute();
$stmt->close();

header("Location: index.php?success=Salary type created successfully");
exit;
?>

