<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

// Fetch dropdown options
$orders = $conn->query("SELECT * FROM orders ORDER BY order_no DESC");
$departments = $conn->query("SELECT * FROM departments WHERE status = 1 ORDER BY name");

$orderOptions = [];
while($o = $orders->fetch_assoc()) {
    $orderOptions[$o['id']] = $o['order_no'];
}

$deptOptions = [];
while($d = $departments->fetch_assoc()) {
    $deptOptions[$d['id']] = $d['name'];
}

layout_start('Add Production Entry');
render_form('store.php');
form_field('Order', 'order_id', 'select', '', true, ['options' => $orderOptions, 'placeholder' => 'Select Order']);
form_field('Department', 'department_id', 'select', '', true, ['options' => $deptOptions, 'placeholder' => 'Select Department']);
form_field('Date', 'date', 'date', date('Y-m-d'), true);
form_field('Quantity Produced', 'quantity_produced', 'number', '0', false, ['min' => 0]);
form_field('Quantity Rejected', 'quantity_rejected', 'number', '0', false, ['min' => 0]);
form_field('Notes', 'notes', 'textarea', '', false, ['rows' => 3]);
form_buttons('Save Production Entry', 'index.php');
render_form_end();
layout_end();
?>

