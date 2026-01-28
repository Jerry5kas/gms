<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

// Fetch dropdown options
$clients = $conn->query("SELECT * FROM clients WHERE status = 1 ORDER BY name");

$clientOptions = [];
while($c = $clients->fetch_assoc()) {
    $clientOptions[$c['id']] = $c['name'];
}

$statusOptions = [
    'Pending' => 'Pending',
    'Quoted' => 'Quoted',
    'Converted' => 'Converted',
    'Cancelled' => 'Cancelled'
];

layout_start('Add Order Inquiry');
render_form('store.php');
form_field('Client', 'client_id', 'select', '', true, ['options' => $clientOptions, 'placeholder' => 'Select Client']);
form_field('Inquiry Date', 'inquiry_date', 'date', date('Y-m-d'), true);
form_field('Description', 'description', 'textarea', '', false, ['rows' => 4]);
form_field('Status', 'status', 'select', 'Pending', false, ['options' => $statusOptions]);
form_buttons('Save Inquiry', 'index.php');
render_form_end();
layout_end();
?>

