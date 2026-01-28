<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$id = $_POST['id'] ?? 0;
$client_id = intval($_POST['client_id'] ?? 0);
$sample_date = $_POST['sample_date'] ?? '';
$description = trim($_POST['description'] ?? '');
$status = trim($_POST['status'] ?? 'Pending');

if (empty($client_id) || empty($sample_date) || empty($id)) {
    header("Location: edit.php?id=" . $id . "&error=Client and Sample Date are required");
    exit;
}

$stmt = $conn->prepare("UPDATE sample_orders SET client_id = ?, sample_date = ?, description = ?, status = ? WHERE id = ?");
$stmt->bind_param("isssi", $client_id, $sample_date, $description, $status, $id);
$stmt->execute();
$stmt->close();

header("Location: index.php?success=Sample order updated successfully");
exit;
?>

