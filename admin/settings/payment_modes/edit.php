<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

$id = $_GET['id'] ?? 0;
$stmt = $conn->prepare("SELECT * FROM payment_modes WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if (!$row) {
    header("Location: index.php?error=Payment mode not found");
    exit;
}

layout_start('Edit Payment Mode');
render_form('update.php');
echo '<input type="hidden" name="id" value="' . $row['id'] . '">';
form_field('Payment Mode Name', 'name', 'text', $row['name'], true);
form_checkbox('Active', 'status', $row['status'] == 1);
form_buttons('Update Payment Mode', 'index.php');
render_form_end();
layout_end();
?>

