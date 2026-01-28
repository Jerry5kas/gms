<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$id = $_POST['id'] ?? 0;
$client_id = intval($_POST['client_id'] ?? 0);
$name = trim($_POST['name'] ?? '');
$designation = trim($_POST['designation'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$status = isset($_POST['status']) ? 1 : 0;

if (empty($name) || empty($id) || empty($client_id)) {
    header("Location: edit.php?id=" . $id . "&client_id=" . $client_id . "&error=Contact name is required");
    exit;
}

$stmt = $conn->prepare("UPDATE client_contacts SET name = ?, designation = ?, email = ?, phone = ?, status = ? WHERE id = ? AND client_id = ?");
$stmt->bind_param("ssssiii", $name, $designation, $email, $phone, $status, $id, $client_id);
$stmt->execute();
$stmt->close();

header("Location: index.php?client_id=" . $client_id . "&success=Contact updated successfully");
exit;
?>

