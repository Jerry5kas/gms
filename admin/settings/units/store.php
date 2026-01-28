<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$name = trim($_POST['name'] ?? '');
$symbol = trim($_POST['symbol'] ?? '');
$status = isset($_POST['status']) ? 1 : 0;

if (empty($name) || empty($symbol)) {
    header("Location: create.php?error=Name and symbol are required");
    exit;
}

$stmt = $conn->prepare("INSERT INTO units (name, symbol, status) VALUES (?, ?, ?)");
$stmt->bind_param("ssi", $name, $symbol, $status);
$stmt->execute();
$stmt->close();

header("Location: index.php?success=Unit created successfully");
exit;
?>

