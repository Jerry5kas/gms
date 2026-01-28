<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

$id = $_GET['id'] ?? 0;
$stmt = $conn->prepare("SELECT * FROM order_inquiries WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if (!$row) {
    header("Location: index.php?error=Inquiry not found");
    exit;
}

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

layout_start('Edit Order Inquiry');
render_form('update.php');
echo '<input type="hidden" name="id" value="' . $row['id'] . '">';
form_field('Client', 'client_id', 'select', $row['client_id'], true, ['options' => $clientOptions, 'placeholder' => 'Select Client']);
form_field('Inquiry Date', 'inquiry_date', 'date', $row['inquiry_date'], true);
form_field('Description', 'description', 'textarea', $row['description'] ?? '', false, ['rows' => 4]);
form_field('Status', 'status', 'select', $row['status'] ?? 'Pending', false, ['options' => $statusOptions]);
form_buttons('Update Inquiry', 'index.php');
render_form_end();
layout_end();
?>

