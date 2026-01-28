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

$stmt = $conn->prepare("SELECT * FROM client_contacts WHERE id = ? AND client_id = ?");
$stmt->bind_param("ii", $id, $client_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if (!$row) {
    header("Location: index.php?client_id=" . $client_id . "&error=Contact not found");
    exit;
}

// Get client info
$clientStmt = $conn->prepare("SELECT name FROM clients WHERE id = ?");
$clientStmt->bind_param("i", $client_id);
$clientStmt->execute();
$clientResult = $clientStmt->get_result();
$client = $clientResult->fetch_assoc();
$clientStmt->close();

layout_start('Edit Contact - ' . ($client['name'] ?? ''));
echo '<div style="margin-bottom: 20px;"><a href="index.php?client_id=' . $client_id . '" class="btn-secondary">← Back to Contacts</a></div>';
render_form('update.php');
echo '<input type="hidden" name="id" value="' . $row['id'] . '">';
echo '<input type="hidden" name="client_id" value="' . $client_id . '">';
form_field('Contact Name', 'name', 'text', $row['name'], true);
form_field('Designation', 'designation', 'text', $row['designation'] ?? '', false);
form_field('Email', 'email', 'email', $row['email'] ?? '', false);
form_field('Phone', 'phone', 'text', $row['phone'] ?? '', false, ['placeholder' => '+91 1234567890']);
form_checkbox('Active', 'status', $row['status'] == 1);
form_buttons('Update Contact', 'index.php?client_id=' . $client_id);
render_form_end();
layout_end();
?>

