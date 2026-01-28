<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$name = trim($_POST['name'] ?? '');
$color = $_POST['color'] ?? '#64748b';
$sequence = intval($_POST['sequence'] ?? 0);
$status = isset($_POST['status']) ? 1 : 0;

if (empty($name)) {
    header("Location: create.php?error=Name is required");
    exit;
}

$stmt = $conn->prepare("INSERT INTO order_statuses (name, color, sequence, status) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssii", $name, $color, $sequence, $status);
$stmt->execute();
$stmt->close();

header("Location: index.php?success=Order status created successfully");
exit;
?>

