<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

$id = $_GET['id'] ?? 0;
$item_id = $_GET['item_id'] ?? 0;

if (empty($id) || empty($item_id)) {
    header("Location: ../items/index.php?error=Invalid parameters");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM stock_transactions WHERE id = ? AND item_id = ?");
$stmt->bind_param("ii", $id, $item_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if (!$row) {
    header("Location: index.php?item_id=" . $item_id . "&error=Transaction not found");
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

layout_start('Edit Stock Transaction - ' . ($item['name'] ?? ''));
echo '<div style="margin-bottom: 20px;"><a href="index.php?item_id=' . $item_id . '" class="btn-secondary">← Back to Transactions</a></div>';
render_form('update.php');
echo '<input type="hidden" name="id" value="' . $row['id'] . '">';
echo '<input type="hidden" name="item_id" value="' . $item_id . '">';
echo '<input type="hidden" name="old_quantity" value="' . $row['quantity'] . '">';
echo '<input type="hidden" name="old_type" value="' . $row['transaction_type'] . '">';
form_field('Transaction Type', 'transaction_type', 'select', $row['transaction_type'], true, ['options' => $transactionTypes]);
form_field('Quantity', 'quantity', 'number', $row['quantity'], true, ['min' => 0, 'step' => '0.01']);
form_field('Reference Type', 'reference_type', 'select', $row['reference_type'] ?? '', false, ['options' => $referenceTypes, 'placeholder' => 'Select Reference Type']);
form_field('Reference ID', 'reference_id', 'number', $row['reference_id'] ?? '', false, ['min' => 0, 'placeholder' => 'Order ID, Production ID, etc.']);
form_field('Notes', 'notes', 'textarea', $row['notes'] ?? '', false, ['rows' => 3]);
form_buttons('Update Transaction', 'index.php?item_id=' . $item_id);
render_form_end();
layout_end();
?>

