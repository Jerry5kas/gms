<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

$id = $_GET['id'] ?? 0;
$client_id = $_GET['client_id'] ?? 0;

if (empty($id) || empty($client_id)) {
    header("Location: ../../index.php?error=Invalid parameters");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM client_documents WHERE id = ? AND client_id = ?");
$stmt->bind_param("ii", $id, $client_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if (!$row) {
    header("Location: index.php?client_id=" . $client_id . "&error=Document not found");
    exit;
}

// Get client info
$clientStmt = $conn->prepare("SELECT name FROM clients WHERE id = ?");
$clientStmt->bind_param("i", $client_id);
$clientStmt->execute();
$clientResult = $clientStmt->get_result();
$client = $clientResult->fetch_assoc();
$clientStmt->close();

$documentTypes = [
    'GST Certificate' => 'GST Certificate',
    'PAN Card' => 'PAN Card',
    'Aadhar' => 'Aadhar',
    'Trade License' => 'Trade License',
    'Bank Details' => 'Bank Details',
    'Other' => 'Other'
];

layout_start('Edit Document - ' . ($client['name'] ?? ''));
echo '<div style="margin-bottom: 20px;"><a href="index.php?client_id=' . $client_id . '" class="btn-secondary">← Back to Documents</a></div>';
render_form('update.php', 'POST', 600);
echo '<input type="hidden" name="id" value="' . $row['id'] . '">';
echo '<input type="hidden" name="client_id" value="' . $client_id . '">';
form_field('Document Name', 'document_name', 'text', $row['document_name'], true);
form_field('Document Type', 'document_type', 'select', $row['document_type'] ?? '', false, ['options' => $documentTypes, 'placeholder' => 'Select Document Type']);
form_field('File Path', 'file_path', 'text', $row['file_path'] ?? '', false, ['placeholder' => '/uploads/documents/file.pdf']);
form_checkbox('Active', 'status', $row['status'] == 1);
form_buttons('Update Document', 'index.php?client_id=' . $client_id);
render_form_end();
layout_end();
?>

