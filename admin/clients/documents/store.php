<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$client_id = intval($_POST['client_id'] ?? 0);
$document_name = trim($_POST['document_name'] ?? '');
$document_type = trim($_POST['document_type'] ?? '');
$file_path = trim($_POST['file_path'] ?? '');
$status = isset($_POST['status']) ? 1 : 0;

if (empty($document_name) || empty($client_id)) {
    header("Location: create.php?client_id=" . $client_id . "&error=Document name is required");
    exit;
}

$stmt = $conn->prepare("INSERT INTO client_documents (client_id, document_name, document_type, file_path, status) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("isssi", $client_id, $document_name, $document_type, $file_path, $status);
$stmt->execute();
$stmt->close();

header("Location: index.php?client_id=" . $client_id . "&success=Document created successfully");
exit;
?>

