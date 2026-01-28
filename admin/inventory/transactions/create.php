<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

$item_id = $_GET['item_id'] ?? 0;

if (empty($item_id)) {
    header("Location: ../items/index.php?error=Item ID is required");
    exit;
}

// Get item info
$itemStmt = $conn->prepare("SELECT name, code FROM inventory_items WHERE id = ?");
$itemStmt->bind_param("i", $item_id);
$itemStmt->execute();
$itemResult = $itemStmt->get_result();
$item = $itemResult->fetch_assoc();
$itemStmt->close();

$transactionTypes = [
    'IN' => 'Stock In',
    'OUT' => 'Stock Out',
    'ADJUSTMENT' => 'Adjustment'
];

$referenceTypes = [
    'Order' => 'Order',
    'Production' => 'Production',
    'Purchase' => 'Purchase',
    'Sale' => 'Sale',
    'Adjustment' => 'Adjustment',
    'Other' => 'Other'
];

layout_start('Add Stock Transaction - ' . ($item['name'] ?? ''));
echo '<div style="margin-bottom: 20px;"><a href="index.php?item_id=' . $item_id . '" class="btn-secondary">← Back to Transactions</a></div>';
render_form('store.php');
echo '<input type="hidden" name="item_id" value="' . $item_id . '">';
form_field('Transaction Type', 'transaction_type', 'select', 'IN', true, ['options' => $transactionTypes]);
form_field('Quantity', 'quantity', 'number', '0', true, ['min' => 0, 'step' => '0.01']);
form_field('Reference Type', 'reference_type', 'select', '', false, ['options' => $referenceTypes, 'placeholder' => 'Select Reference Type']);
form_field('Reference ID', 'reference_id', 'number', '', false, ['min' => 0, 'placeholder' => 'Order ID, Production ID, etc.']);
form_field('Notes', 'notes', 'textarea', '', false, ['rows' => 3]);
form_buttons('Save Transaction', 'index.php?item_id=' . $item_id);
render_form_end();
layout_end();
?>

