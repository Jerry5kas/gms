<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

// Fetch dropdown options
$staff = $conn->query("SELECT * FROM staff WHERE status = 1 ORDER BY name");
$salaryTypes = $conn->query("SELECT * FROM salary_types WHERE status = 1 ORDER BY name");

$staffOptions = [];
while($s = $staff->fetch_assoc()) {
    $staffOptions[$s['id']] = $s['name'] . ' (' . $s['employee_id'] . ')';
}

$salaryOptions = [];
while($s = $salaryTypes->fetch_assoc()) {
    $salaryOptions[$s['id']] = $s['name'];
}

// Default to current month/year
$currentMonth = date('n');
$currentYear = date('Y');

layout_start('Add Salary');
render_form('store.php');
form_field('Staff', 'staff_id', 'select', '', true, ['options' => $staffOptions, 'placeholder' => 'Select Staff']);
form_field('Month', 'month', 'number', $currentMonth, true, ['min' => 1, 'max' => 12]);
form_field('Year', 'year', 'number', $currentYear, true, ['min' => 2020, 'max' => 2100]);
form_field('Salary Type', 'salary_type_id', 'select', '', false, ['options' => $salaryOptions, 'placeholder' => 'Select Salary Type']);
form_field('Basic Salary', 'basic_salary', 'number', '0', false, ['min' => 0, 'step' => '0.01']);
form_field('Allowances', 'allowances', 'number', '0', false, ['min' => 0, 'step' => '0.01']);
form_field('Deductions', 'deductions', 'number', '0', false, ['min' => 0, 'step' => '0.01']);
form_checkbox('Active', 'status', true);
form_buttons('Save Salary', 'index.php');
render_form_end();
layout_end();
?>

