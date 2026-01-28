<?php
include('../../middleware/auth_check.php');
include('../../config/db.php');

$id = $_POST['id'] ?? 0;
$name = trim($_POST['name'] ?? '');
$client_type = trim($_POST['client_type'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');
$gstin = trim($_POST['gstin'] ?? '');
$status = isset($_POST['status']) ? 1 : 0;

if (empty($name) || empty($id)) {
    header("Location: edit.php?id=" . $id . "&error=Client name is required");
    exit;
}

$stmt = $conn->prepare("UPDATE clients SET name = ?, client_type = ?, email = ?, phone = ?, address = ?, gstin = ?, status = ? WHERE id = ?");
$stmt->bind_param("ssssssii", $name, $client_type, $email, $phone, $address, $gstin, $status, $id);
$stmt->execute();
$stmt->close();

header("Location: index.php?success=Client updated successfully");
exit;
?>

