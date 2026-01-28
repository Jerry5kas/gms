<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

$id = $_GET['id'] ?? 0;
$stmt = $conn->prepare("SELECT * FROM salaries WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if (!$row) {
    header("Location: index.php?error=Salary record not found");
    exit;
}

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

layout_start('Edit Salary');
render_form('update.php');
echo '<input type="hidden" name="id" value="' . $row['id'] . '">';
form_field('Staff', 'staff_id', 'select', $row['staff_id'], true, ['options' => $staffOptions, 'placeholder' => 'Select Staff']);
form_field('Month', 'month', 'number', $row['month'], true, ['min' => 1, 'max' => 12]);
form_field('Year', 'year', 'number', $row['year'], true, ['min' => 2020, 'max' => 2100]);
form_field('Salary Type', 'salary_type_id', 'select', $row['salary_type_id'] ?? '', false, ['options' => $salaryOptions, 'placeholder' => 'Select Salary Type']);
form_field('Basic Salary', 'basic_salary', 'number', $row['basic_salary'], false, ['min' => 0, 'step' => '0.01']);
form_field('Allowances', 'allowances', 'number', $row['allowances'], false, ['min' => 0, 'step' => '0.01']);
form_field('Deductions', 'deductions', 'number', $row['deductions'], false, ['min' => 0, 'step' => '0.01']);
form_checkbox('Active', 'status', $row['status'] == 1);
form_buttons('Update Salary', 'index.php');
render_form_end();
layout_end();
?>

