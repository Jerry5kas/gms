<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

$id = $_GET['id'] ?? 0;
$stmt = $conn->prepare("SELECT * FROM inventory_items WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if (!$row) {
    header("Location: index.php?error=Item not found");
    exit;
}

// Fetch dropdown options
$categories = $conn->query("SELECT * FROM inventory_categories WHERE status = 1 ORDER BY name");
$units = $conn->query("SELECT * FROM units WHERE status = 1 ORDER BY name");

$categoryOptions = [];
while($c = $categories->fetch_assoc()) {
    $categoryOptions[$c['id']] = $c['name'];
}

$unitOptions = [];
while($u = $units->fetch_assoc()) {
    $unitOptions[$u['id']] = $u['name'] . ' (' . ($u['symbol'] ?? '') . ')';
}

layout_start('Edit Inventory Item');
render_form('update.php');
echo '<input type="hidden" name="id" value="' . $row['id'] . '">';
form_field('Item Name', 'name', 'text', $row['name'], true);
form_field('Item Code', 'code', 'text', $row['code'] ?? '', false, ['placeholder' => 'ITEM-001']);
form_field('Category', 'category_id', 'select', $row['category_id'] ?? '', false, ['options' => $categoryOptions, 'placeholder' => 'Select Category']);
form_field('Unit', 'unit_id', 'select', $row['unit_id'] ?? '', false, ['options' => $unitOptions, 'placeholder' => 'Select Unit']);
form_field('Current Stock', 'current_stock', 'number', $row['current_stock'], false, ['min' => 0, 'step' => '0.01']);
form_checkbox('Active', 'status', $row['status'] == 1);
form_buttons('Update Item', 'index.php');
render_form_end();
layout_end();
?>

