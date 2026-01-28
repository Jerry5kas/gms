<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$staff_id = intval($_POST['staff_id'] ?? 0);
$month = intval($_POST['month'] ?? 0);
$year = intval($_POST['year'] ?? 0);
$salary_type_id = !empty($_POST['salary_type_id']) ? intval($_POST['salary_type_id']) : null;
$basic_salary = floatval($_POST['basic_salary'] ?? 0);
$allowances = floatval($_POST['allowances'] ?? 0);
$deductions = floatval($_POST['deductions'] ?? 0);
$net_salary = $basic_salary + $allowances - $deductions;
$status = isset($_POST['status']) ? 1 : 0;

if (empty($staff_id) || empty($month) || empty($year)) {
    header("Location: create.php?error=Staff, Month and Year are required");
    exit;
}

$stmt = $conn->prepare("INSERT INTO salaries (staff_id, salary_type_id, basic_salary, allowances, deductions, net_salary, month, year, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("iidddiiii", $staff_id, $salary_type_id, $basic_salary, $allowances, $deductions, $net_salary, $month, $year, $status);
$stmt->execute();
$stmt->close();

header("Location: index.php?success=Salary record created successfully");
exit;
?>

