<?php
include('../../middleware/auth_check.php');
include('../../config/db.php');
include('../../includes/layout.php');
include('../../includes/components.php');

$id = $_GET['id'] ?? 0;
$stmt = $conn->prepare("SELECT * FROM clients WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if (!$row) {
    header("Location: index.php?error=Client not found");
    exit;
}

$clientTypes = [
    'Buying Office' => 'Buying Office',
    'Direct Client' => 'Direct Client',
    'Export Agent' => 'Export Agent',
    'Local Buyer' => 'Local Buyer'
];

layout_start('Edit Client');
render_form('update.php');
echo '<input type="hidden" name="id" value="' . $row['id'] . '">';
form_field('Client Name', 'name', 'text', $row['name'], true);
form_field('Client Type', 'client_type', 'select', $row['client_type'] ?? '', false, ['options' => $clientTypes, 'placeholder' => 'Select Client Type']);
form_field('Email', 'email', 'email', $row['email'] ?? '', false);
form_field('Phone', 'phone', 'text', $row['phone'] ?? '', false, ['placeholder' => '+91 1234567890']);
form_field('Address', 'address', 'textarea', $row['address'] ?? '', false, ['rows' => 3]);
form_field('GSTIN', 'gstin', 'text', $row['gstin'] ?? '', false, ['placeholder' => 'GSTIN Number', 'maxlength' => 15]);
form_checkbox('Active', 'status', $row['status'] == 1);
form_buttons('Update Client', 'index.php');
render_form_end();
layout_end();
?>

