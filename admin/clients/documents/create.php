<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

$client_id = $_GET['client_id'] ?? 0;

if (empty($client_id)) {
    header("Location: ../../index.php?error=Client ID is required");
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

layout_start('Add Document - ' . ($client['name'] ?? ''));
echo '<div style="margin-bottom: 20px;"><a href="index.php?client_id=' . $client_id . '" class="btn-secondary">← Back to Documents</a></div>';
render_form('store.php', 'POST', 600);
echo '<input type="hidden" name="client_id" value="' . $client_id . '">';
form_field('Document Name', 'document_name', 'text', '', true);
form_field('Document Type', 'document_type', 'select', '', false, ['options' => $documentTypes, 'placeholder' => 'Select Document Type']);
form_field('File Path', 'file_path', 'text', '', false, ['placeholder' => '/uploads/documents/file.pdf']);
form_checkbox('Active', 'status', true);
form_buttons('Save Document', 'index.php?client_id=' . $client_id);
render_form_end();
layout_end();
?>

