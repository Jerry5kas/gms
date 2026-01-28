<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

$id = $_GET['id'] ?? 0;
$stmt = $conn->prepare("SELECT * FROM production_entries WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if (!$row) {
    header("Location: index.php?error=Production entry not found");
    exit;
}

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

layout_start('Edit Production Entry');
render_form('update.php');
echo '<input type="hidden" name="id" value="' . $row['id'] . '">';
form_field('Order', 'order_id', 'select', $row['order_id'], true, ['options' => $orderOptions, 'placeholder' => 'Select Order']);
form_field('Department', 'department_id', 'select', $row['department_id'], true, ['options' => $deptOptions, 'placeholder' => 'Select Department']);
form_field('Date', 'date', 'date', $row['date'], true);
form_field('Quantity Produced', 'quantity_produced', 'number', $row['quantity_produced'], false, ['min' => 0]);
form_field('Quantity Rejected', 'quantity_rejected', 'number', $row['quantity_rejected'], false, ['min' => 0]);
form_field('Notes', 'notes', 'textarea', $row['notes'] ?? '', false, ['rows' => 3]);
form_buttons('Update Production Entry', 'index.php');
render_form_end();
layout_end();
?>

