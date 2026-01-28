<?php
include('../../middleware/auth_check.php');
include('../../config/db.php');
include('../../includes/layout.php');
include('../../includes/components.php');

// Fetch dropdown options
$departments = $conn->query("SELECT * FROM departments WHERE status = 1 ORDER BY name");
$designations = $conn->query("SELECT * FROM designations WHERE status = 1 ORDER BY name");
$shifts = $conn->query("SELECT * FROM shifts WHERE status = 1 ORDER BY name");
$salaryTypes = $conn->query("SELECT * FROM salary_types WHERE status = 1 ORDER BY name");
$locations = $conn->query("SELECT * FROM locations WHERE status = 1 ORDER BY name");

// Build options arrays
$deptOptions = [];
while($row = $departments->fetch_assoc()) {
    $deptOptions[$row['id']] = $row['name'];
}

$desigOptions = [];
while($row = $designations->fetch_assoc()) {
    $desigOptions[$row['id']] = $row['name'];
}

$shiftOptions = [];
while($row = $shifts->fetch_assoc()) {
    $shiftOptions[$row['id']] = $row['name'];
}

$salaryOptions = [];
while($row = $salaryTypes->fetch_assoc()) {
    $salaryOptions[$row['id']] = $row['name'];
}

$locationOptions = [];
while($row = $locations->fetch_assoc()) {
    $locationOptions[$row['id']] = $row['name'];
}

layout_start('Add Staff');
render_form('store.php');
form_field('Employee ID', 'employee_id', 'text', '', true, ['placeholder' => 'EMP001']);
form_field('Name', 'name', 'text', '', true);
form_field('Email', 'email', 'email', '', false);
form_field('Phone', 'phone', 'text', '', false, ['placeholder' => '+91 1234567890']);
form_field('Address', 'address', 'textarea', '', false, ['rows' => 3]);
form_field('Department', 'department_id', 'select', '', false, ['options' => $deptOptions, 'placeholder' => 'Select Department']);
form_field('Designation', 'designation_id', 'select', '', false, ['options' => $desigOptions, 'placeholder' => 'Select Designation']);
form_field('Shift', 'shift_id', 'select', '', false, ['options' => $shiftOptions, 'placeholder' => 'Select Shift']);
form_field('Salary Type', 'salary_type_id', 'select', '', false, ['options' => $salaryOptions, 'placeholder' => 'Select Salary Type']);
form_field('Location', 'location_id', 'select', '', false, ['options' => $locationOptions, 'placeholder' => 'Select Location']);
form_field('Joining Date', 'joining_date', 'date', '', false);
form_checkbox('Active', 'status', true);
form_buttons('Save Staff', 'index.php');
render_form_end();
layout_end();
?>
