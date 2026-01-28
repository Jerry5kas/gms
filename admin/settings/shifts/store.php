<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$name = trim($_POST['name'] ?? '');
$start_time = $_POST['start_time'] ?? '';
$end_time = $_POST['end_time'] ?? '';
$status = isset($_POST['status']) ? 1 : 0;

if (empty($name) || empty($start_time) || empty($end_time)) {
    header("Location: create.php?error=All fields are required");
    exit;
}

$stmt = $conn->prepare("INSERT INTO shifts (name, start_time, end_time, status) VALUES (?, ?, ?, ?)");
$stmt->bind_param("sssi", $name, $start_time, $end_time, $status);
$stmt->execute();
$stmt->close();

header("Location: index.php?success=Shift created successfully");
exit;
?>

