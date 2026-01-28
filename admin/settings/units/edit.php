<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

$id = $_GET['id'] ?? 0;
$stmt = $conn->prepare("SELECT * FROM units WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if (!$row) {
    header("Location: index.php?error=Unit not found");
    exit;
}

layout_start('Edit Unit');
render_form('update.php');
echo '<input type="hidden" name="id" value="' . $row['id'] . '">';
form_field('Unit Name', 'name', 'text', $row['name'], true);
form_field('Symbol', 'symbol', 'text', $row['symbol'], true, ['maxlength' => 10]);
form_checkbox('Active', 'status', $row['status'] == 1);
form_buttons('Update Unit', 'index.php');
render_form_end();
layout_end();
?>

