<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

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

layout_start('Add Inventory Item');
render_form('store.php');
form_field('Item Name', 'name', 'text', '', true);
form_field('Item Code', 'code', 'text', '', false, ['placeholder' => 'ITEM-001']);
form_field('Category', 'category_id', 'select', '', false, ['options' => $categoryOptions, 'placeholder' => 'Select Category']);
form_field('Unit', 'unit_id', 'select', '', false, ['options' => $unitOptions, 'placeholder' => 'Select Unit']);
form_field('Initial Stock', 'current_stock', 'number', '0', false, ['min' => 0, 'step' => '0.01']);
form_checkbox('Active', 'status', true);
form_buttons('Save Item', 'index.php');
render_form_end();
layout_end();
?>

