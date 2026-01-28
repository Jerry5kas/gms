<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$id = $_POST['id'] ?? 0;
$name = trim($_POST['name'] ?? '');
$start_time = $_POST['start_time'] ?? '';
$end_time = $_POST['end_time'] ?? '';
$status = isset($_POST['status']) ? 1 : 0;

if (empty($name) || empty($start_time) || empty($end_time) || empty($id)) {
    header("Location: edit.php?id=" . $id . "&error=All fields are required");
    exit;
}

$stmt = $conn->prepare("UPDATE shifts SET name = ?, start_time = ?, end_time = ?, status = ? WHERE id = ?");
$stmt->bind_param("sssii", $name, $start_time, $end_time, $status, $id);
$stmt->execute();
$stmt->close();

header("Location: index.php?success=Shift updated successfully");
exit;
?>

