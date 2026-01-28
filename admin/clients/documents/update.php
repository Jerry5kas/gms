<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$id = $_POST['id'] ?? 0;
$client_id = intval($_POST['client_id'] ?? 0);
$document_name = trim($_POST['document_name'] ?? '');
$document_type = trim($_POST['document_type'] ?? '');
$file_path = trim($_POST['file_path'] ?? '');
$status = isset($_POST['status']) ? 1 : 0;

if (empty($document_name) || empty($id) || empty($client_id)) {
    header("Location: edit.php?id=" . $id . "&client_id=" . $client_id . "&error=Document name is required");
    exit;
}

$stmt = $conn->prepare("UPDATE client_documents SET document_name = ?, document_type = ?, file_path = ?, status = ? WHERE id = ? AND client_id = ?");
$stmt->bind_param("sssiii", $document_name, $document_type, $file_path, $status, $id, $client_id);
$stmt->execute();
$stmt->close();

header("Location: index.php?client_id=" . $client_id . "&success=Document updated successfully");
exit;
?>

