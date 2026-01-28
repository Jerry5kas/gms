<?php
include('../../middleware/auth_check.php');
include('../../config/db.php');
include('../../includes/layout.php');
include('../../includes/components.php');

$id = $_GET['id'] ?? 0;
$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if (!$row) {
    header("Location: index.php?error=Order not found");
    exit;
}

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

layout_start('Edit Order');
render_form('update.php');
echo '<input type="hidden" name="id" value="' . $row['id'] . '">';
form_field('Order Number', 'order_no', 'text', $row['order_no'], true, ['placeholder' => 'ORD-001']);
form_field('Client', 'client_id', 'select', $row['client_id'] ?? '', true, ['options' => $clientOptions, 'placeholder' => 'Select Client']);
form_field('Order Type', 'order_type', 'select', $row['order_type'] ?? '', false, ['options' => $orderTypes, 'placeholder' => 'Select Order Type']);
form_field('Delivery Date', 'delivery_date', 'date', $row['delivery_date'] ?? '', false);
form_field('Total Amount', 'total_amount', 'number', $row['total_amount'] ?? 0, false, ['min' => 0, 'step' => '0.01']);
form_field('Status', 'status_id', 'select', $row['status_id'] ?? '', false, ['options' => $statusOptions, 'placeholder' => 'Select Status']);
form_buttons('Update Order', 'index.php');
render_form_end();
layout_end();
?>

