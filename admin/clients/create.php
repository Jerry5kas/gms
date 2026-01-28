<?php
include('../../middleware/auth_check.php');
include('../../config/db.php');
include('../../includes/layout.php');
include('../../includes/components.php');

$clientTypes = [
    'Buying Office' => 'Buying Office',
    'Direct Client' => 'Direct Client',
    'Export Agent' => 'Export Agent',
    'Local Buyer' => 'Local Buyer'
];

layout_start('Add Client');
render_form('store.php');
form_field('Client Name', 'name', 'text', '', true);
form_field('Client Type', 'client_type', 'select', '', false, ['options' => $clientTypes, 'placeholder' => 'Select Client Type']);
form_field('Email', 'email', 'email', '', false);
form_field('Phone', 'phone', 'text', '', false, ['placeholder' => '+91 1234567890']);
form_field('Address', 'address', 'textarea', '', false, ['rows' => 3]);
form_field('GSTIN', 'gstin', 'text', '', false, ['placeholder' => 'GSTIN Number', 'maxlength' => 15]);
form_checkbox('Active', 'status', true);
form_buttons('Save Client', 'index.php');
render_form_end();
layout_end();
?>

