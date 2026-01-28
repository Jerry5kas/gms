<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

$id = $_GET['id'] ?? 0;
$stmt = $conn->prepare("SELECT * FROM attendance WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if (!$row) {
    header("Location: index.php?error=Attendance record not found");
    exit;
}

// Fetch dropdown options
$staff = $conn->query("SELECT * FROM staff WHERE status = 1 ORDER BY name");
$shifts = $conn->query("SELECT * FROM shifts WHERE status = 1 ORDER BY name");

$staffOptions = [];
while($s = $staff->fetch_assoc()) {
    $staffOptions[$s['id']] = $s['name'] . ' (' . $s['employee_id'] . ')';
}

$shiftOptions = [];
while($s = $shifts->fetch_assoc()) {
    $shiftOptions[$s['id']] = $s['name'];
}

layout_start('Edit Attendance');
render_form('update.php');
echo '<input type="hidden" name="id" value="' . $row['id'] . '">';
form_field('Staff', 'staff_id', 'select', $row['staff_id'], true, ['options' => $staffOptions, 'placeholder' => 'Select Staff']);
form_field('Date', 'date', 'date', $row['date'], true);
form_field('Shift', 'shift_id', 'select', $row['shift_id'] ?? '', false, ['options' => $shiftOptions, 'placeholder' => 'Select Shift']);
form_field('Check In', 'check_in', 'time', $row['check_in'] ?? '', false);
form_field('Check Out', 'check_out', 'time', $row['check_out'] ?? '', false);
form_field('Overtime Hours', 'overtime_hours', 'number', $row['overtime_hours'] ?? 0, false, ['min' => 0, 'step' => '0.01']);
form_checkbox('Active', 'status', $row['status'] == 1);
form_buttons('Update Attendance', 'index.php');
render_form_end();
layout_end();
?>

