<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$client_id = intval($_POST['client_id'] ?? 0);
$name = trim($_POST['name'] ?? '');
$designation = trim($_POST['designation'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$status = isset($_POST['status']) ? 1 : 0;

if (empty($name) || empty($client_id)) {
    header("Location: create.php?client_id=" . $client_id . "&error=Contact name is required");
    exit;
}

$stmt = $conn->prepare("INSERT INTO client_contacts (client_id, name, designation, email, phone, status) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("issssi", $client_id, $name, $designation, $email, $phone, $status);
$stmt->execute();
$stmt->close();

header("Location: index.php?client_id=" . $client_id . "&success=Contact created successfully");
exit;
?>

