<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

$id = $_GET['id'] ?? 0;
$production_entry_id = $_GET['production_entry_id'] ?? 0;

if (empty($id) || empty($production_entry_id)) {
    header("Location: ../entries/index.php?error=Invalid parameters");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM rejection_logs WHERE id = ? AND production_entry_id = ?");
$stmt->bind_param("ii", $id, $production_entry_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if (!$row) {
    header("Location: index.php?production_entry_id=" . $production_entry_id . "&error=Rejection log not found");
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

layout_start('Edit Rejection Log - ' . ($entry['order_no'] ?? ''));
echo '<div style="margin-bottom: 20px;"><a href="index.php?production_entry_id=' . $production_entry_id . '" class="btn-secondary">← Back to Rejection Logs</a></div>';
render_form('update.php');
echo '<input type="hidden" name="id" value="' . $row['id'] . '">';
echo '<input type="hidden" name="production_entry_id" value="' . $production_entry_id . '">';
form_field('Rejection Reason', 'rejection_reason', 'text', $row['rejection_reason'], true, ['placeholder' => 'e.g., Defect in stitching, Color mismatch, etc.']);
form_field('Quantity', 'quantity', 'number', $row['quantity'], false, ['min' => 0]);
form_buttons('Update Rejection Log', 'index.php?production_entry_id=' . $production_entry_id);
render_form_end();
layout_end();
?>

