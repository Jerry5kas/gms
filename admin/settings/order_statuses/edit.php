<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

$id = $_GET['id'] ?? 0;
$stmt = $conn->prepare("SELECT * FROM order_statuses WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if (!$row) {
    header("Location: index.php?error=Order status not found");
    exit;
}

layout_start('Edit Order Status');
render_form('update.php');
echo '<input type="hidden" name="id" value="' . $row['id'] . '">';
form_field('Status Name', 'name', 'text', $row['name'], true);
form_field('Color', 'color', 'color', $row['color'], true);
form_field('Sequence', 'sequence', 'number', $row['sequence'], true, ['min' => 0, 'help' => 'Lower numbers appear first']);
form_checkbox('Active', 'status', $row['status'] == 1);
form_buttons('Update Order Status', 'index.php');
render_form_end();
layout_end();
?>

