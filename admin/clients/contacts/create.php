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

layout_start('Add Contact - ' . ($client['name'] ?? ''));
echo '<div style="margin-bottom: 20px;"><a href="index.php?client_id=' . $client_id . '" class="btn-secondary">← Back to Contacts</a></div>';
render_form('store.php');
echo '<input type="hidden" name="client_id" value="' . $client_id . '">';
form_field('Contact Name', 'name', 'text', '', true);
form_field('Designation', 'designation', 'text', '', false);
form_field('Email', 'email', 'email', '', false);
form_field('Phone', 'phone', 'text', '', false, ['placeholder' => '+91 1234567890']);
form_checkbox('Active', 'status', true);
form_buttons('Save Contact', 'index.php?client_id=' . $client_id);
render_form_end();
layout_end();
?>

