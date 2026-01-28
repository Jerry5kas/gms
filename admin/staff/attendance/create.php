<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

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

layout_start('Add Attendance');
render_form('store.php');
form_field('Staff', 'staff_id', 'select', '', true, ['options' => $staffOptions, 'placeholder' => 'Select Staff']);
form_field('Date', 'date', 'date', date('Y-m-d'), true);
form_field('Shift', 'shift_id', 'select', '', false, ['options' => $shiftOptions, 'placeholder' => 'Select Shift']);
form_field('Check In', 'check_in', 'time', '', false);
form_field('Check Out', 'check_out', 'time', '', false);
form_field('Overtime Hours', 'overtime_hours', 'number', '0', false, ['min' => 0, 'step' => '0.01']);
form_checkbox('Active', 'status', true);
form_buttons('Save Attendance', 'index.php');
render_form_end();
layout_end();
?>

