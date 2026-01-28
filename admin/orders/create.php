<?php
include('../../middleware/auth_check.php');
include('../../config/db.php');
include('../../includes/layout.php');
include('../../includes/components.php');

// Fetch dropdown options
$clients = $conn->query("SELECT * FROM clients WHERE status = 1 ORDER BY name");
$orderStatuses = $conn->query("SELECT * FROM order_statuses WHERE status = 1 ORDER BY sequence");

$clientOptions = [];
while($c = $clients->fetch_assoc()) {
    $clientOptions[$c['id']] = $c['name'];
}

$statusOptions = [];
while($s = $orderStatuses->fetch_assoc()) {
    $statusOptions[$s['id']] = $s['name'];
}

$orderTypes = [
    'Sample' => 'Sample',
    'Bulk' => 'Bulk',
    'Repeat' => 'Repeat'
];

layout_start('Add Order');
render_form('store.php');
form_field('Order Number', 'order_no', 'text', '', true, ['placeholder' => 'ORD-001']);
form_field('Client', 'client_id', 'select', '', true, ['options' => $clientOptions, 'placeholder' => 'Select Client']);
form_field('Order Type', 'order_type', 'select', '', false, ['options' => $orderTypes, 'placeholder' => 'Select Order Type']);
form_field('Delivery Date', 'delivery_date', 'date', '', false);
form_field('Total Amount', 'total_amount', 'number', '0', false, ['min' => 0, 'step' => '0.01']);
form_field('Status', 'status_id', 'select', '', false, ['options' => $statusOptions, 'placeholder' => 'Select Status']);
form_buttons('Save Order', 'index.php');
render_form_end();
layout_end();
?>
