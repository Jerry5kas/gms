<?php
include('../../middleware/auth_check.php');
include('../../config/db.php');
include('../../includes/layout.php');
include('../../includes/components.php');

$id = $_GET['id'] ?? 0;
$stmt = $conn->prepare("SELECT * FROM staff WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if (!$row) {
    header("Location: index.php?error=Staff member not found");
    exit;
}

// Fetch dropdown options
$departments = $conn->query("SELECT * FROM departments WHERE status = 1 ORDER BY name");
$designations = $conn->query("SELECT * FROM designations WHERE status = 1 ORDER BY name");
$shifts = $conn->query("SELECT * FROM shifts WHERE status = 1 ORDER BY name");
$salaryTypes = $conn->query("SELECT * FROM salary_types WHERE status = 1 ORDER BY name");
$locations = $conn->query("SELECT * FROM locations WHERE status = 1 ORDER BY name");

// Build options arrays
$deptOptions = [];
while($d = $departments->fetch_assoc()) {
    $deptOptions[$d['id']] = $d['name'];
}

$desigOptions = [];
while($d = $designations->fetch_assoc()) {
    $desigOptions[$d['id']] = $d['name'];
}

$shiftOptions = [];
while($s = $shifts->fetch_assoc()) {
    $shiftOptions[$s['id']] = $s['name'];
}

$salaryOptions = [];
while($s = $salaryTypes->fetch_assoc()) {
    $salaryOptions[$s['id']] = $s['name'];
}

$locationOptions = [];
while($l = $locations->fetch_assoc()) {
    $locationOptions[$l['id']] = $l['name'];
}

layout_start('Edit Staff');
render_form('update.php');
echo '<input type="hidden" name="id" value="' . $row['id'] . '">';
form_field('Employee ID', 'employee_id', 'text', $row['employee_id'], true, ['placeholder' => 'EMP001']);
form_field('Name', 'name', 'text', $row['name'], true);
form_field('Email', 'email', 'email', $row['email'] ?? '', false);
form_field('Phone', 'phone', 'text', $row['phone'] ?? '', false, ['placeholder' => '+91 1234567890']);
form_field('Address', 'address', 'textarea', $row['address'] ?? '', false, ['rows' => 3]);
form_field('Department', 'department_id', 'select', $row['department_id'] ?? '', false, ['options' => $deptOptions, 'placeholder' => 'Select Department']);
form_field('Designation', 'designation_id', 'select', $row['designation_id'] ?? '', false, ['options' => $desigOptions, 'placeholder' => 'Select Designation']);
form_field('Shift', 'shift_id', 'select', $row['shift_id'] ?? '', false, ['options' => $shiftOptions, 'placeholder' => 'Select Shift']);
form_field('Salary Type', 'salary_type_id', 'select', $row['salary_type_id'] ?? '', false, ['options' => $salaryOptions, 'placeholder' => 'Select Salary Type']);
form_field('Location', 'location_id', 'select', $row['location_id'] ?? '', false, ['options' => $locationOptions, 'placeholder' => 'Select Location']);
form_field('Joining Date', 'joining_date', 'date', $row['joining_date'] ?? '', false);
form_checkbox('Active', 'status', $row['status'] == 1);
form_buttons('Update Staff', 'index.php');
render_form_end();
layout_end();
?>

