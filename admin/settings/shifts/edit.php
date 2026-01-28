<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

$id = $_GET['id'] ?? 0;
$stmt = $conn->prepare("SELECT * FROM shifts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if (!$row) {
    header("Location: index.php?error=Shift not found");
    exit;
}

layout_start('Edit Shift');
render_form('update.php');
echo '<input type="hidden" name="id" value="' . $row['id'] . '">';
form_field('Shift Name', 'name', 'text', $row['name'], true);
echo '<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 20px;">';
form_field('Start Time', 'start_time', 'time', date('H:i', strtotime($row['start_time'])), true);
form_field('End Time', 'end_time', 'time', date('H:i', strtotime($row['end_time'])), true);
echo '</div>';
form_checkbox('Active', 'status', $row['status'] == 1);
form_buttons('Update Shift', 'index.php');
render_form_end();
layout_end();
?>

