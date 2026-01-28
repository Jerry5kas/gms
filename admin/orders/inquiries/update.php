<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$id = $_POST['id'] ?? 0;
$client_id = intval($_POST['client_id'] ?? 0);
$inquiry_date = $_POST['inquiry_date'] ?? '';
$description = trim($_POST['description'] ?? '');
$status = trim($_POST['status'] ?? 'Pending');

if (empty($client_id) || empty($inquiry_date) || empty($id)) {
    header("Location: edit.php?id=" . $id . "&error=Client and Inquiry Date are required");
    exit;
}

$stmt = $conn->prepare("UPDATE order_inquiries SET client_id = ?, inquiry_date = ?, description = ?, status = ? WHERE id = ?");
$stmt->bind_param("isssi", $client_id, $inquiry_date, $description, $status, $id);
$stmt->execute();
$stmt->close();

header("Location: index.php?success=Inquiry updated successfully");
exit;
?>

