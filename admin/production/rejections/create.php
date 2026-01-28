<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

$production_entry_id = $_GET['production_entry_id'] ?? 0;

if (empty($production_entry_id)) {
    header("Location: ../entries/index.php?error=Production Entry ID is required");
    exit;
}

// Get production entry info
$entryStmt = $conn->prepare("
    SELECT pe.*, o.order_no, d.name as department_name
    FROM production_entries pe
    LEFT JOIN orders o ON pe.order_id = o.id
    LEFT JOIN departments d ON pe.department_id = d.id
    WHERE pe.id = ?
");
$entryStmt->bind_param("i", $production_entry_id);
$entryStmt->execute();
$entryResult = $entryStmt->get_result();
$entry = $entryResult->fetch_assoc();
$entryStmt->close();

layout_start('Add Rejection Log - ' . ($entry['order_no'] ?? ''));
echo '<div style="margin-bottom: 20px;"><a href="index.php?production_entry_id=' . $production_entry_id . '" class="btn-secondary">← Back to Rejection Logs</a></div>';
render_form('store.php');
echo '<input type="hidden" name="production_entry_id" value="' . $production_entry_id . '">';
form_field('Rejection Reason', 'rejection_reason', 'text', '', true, ['placeholder' => 'e.g., Defect in stitching, Color mismatch, etc.']);
form_field('Quantity', 'quantity', 'number', '0', false, ['min' => 0]);
form_buttons('Save Rejection Log', 'index.php?production_entry_id=' . $production_entry_id);
render_form_end();
layout_end();
?>

