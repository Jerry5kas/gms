<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$id = $_POST['id'] ?? 0;
$name = trim($_POST['name'] ?? '');
$symbol = trim($_POST['symbol'] ?? '');
$status = isset($_POST['status']) ? 1 : 0;

if (empty($name) || empty($symbol) || empty($id)) {
    header("Location: edit.php?id=" . $id . "&error=Name and symbol are required");
    exit;
}

$stmt = $conn->prepare("UPDATE units SET name = ?, symbol = ?, status = ? WHERE id = ?");
$stmt->bind_param("ssii", $name, $symbol, $status, $id);
$stmt->execute();
$stmt->close();

header("Location: index.php?success=Unit updated successfully");
exit;
?>

