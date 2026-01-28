<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$id = $_POST['id'] ?? 0;
$name = trim($_POST['name'] ?? '');
$description = trim($_POST['description'] ?? '');
$status = isset($_POST['status']) ? 1 : 0;

if (empty($name) || empty($id)) {
    header("Location: edit.php?id=" . $id . "&error=Category name is required");
    exit;
}

$stmt = $conn->prepare("UPDATE inventory_categories SET name = ?, description = ?, status = ? WHERE id = ?");
$stmt->bind_param("ssii", $name, $description, $status, $id);
$stmt->execute();
$stmt->close();

header("Location: index.php?success=Category updated successfully");
exit;
?>

