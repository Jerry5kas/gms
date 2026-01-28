<?php
include('../../middleware/auth_check.php');
include('../../config/db.php');

$name = trim($_POST['name'] ?? '');
$client_type = trim($_POST['client_type'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');
$gstin = trim($_POST['gstin'] ?? '');
$status = isset($_POST['status']) ? 1 : 0;

if (empty($name)) {
    header("Location: create.php?error=Client name is required");
    exit;
}

$stmt = $conn->prepare("INSERT INTO clients (name, client_type, email, phone, address, gstin, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssssi", $name, $client_type, $email, $phone, $address, $gstin, $status);
$stmt->execute();
$stmt->close();

header("Location: index.php?success=Client created successfully");
exit;
?>

