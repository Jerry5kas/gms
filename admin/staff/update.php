<?php
include('../../middleware/auth_check.php');
include('../../config/db.php');

$id = $_POST['id'] ?? 0;
$employee_id = trim($_POST['employee_id'] ?? '');
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');
$department_id = !empty($_POST['department_id']) ? intval($_POST['department_id']) : null;
$designation_id = !empty($_POST['designation_id']) ? intval($_POST['designation_id']) : null;
$shift_id = !empty($_POST['shift_id']) ? intval($_POST['shift_id']) : null;
$salary_type_id = !empty($_POST['salary_type_id']) ? intval($_POST['salary_type_id']) : null;
$location_id = !empty($_POST['location_id']) ? intval($_POST['location_id']) : null;
$joining_date = !empty($_POST['joining_date']) ? $_POST['joining_date'] : null;
$status = isset($_POST['status']) ? 1 : 0;

if (empty($employee_id) || empty($name) || empty($id)) {
    header("Location: edit.php?id=" . $id . "&error=Employee ID and Name are required");
    exit;
}

$stmt = $conn->prepare("UPDATE staff SET employee_id = ?, name = ?, email = ?, phone = ?, address = ?, department_id = ?, designation_id = ?, shift_id = ?, salary_type_id = ?, location_id = ?, joining_date = ?, status = ? WHERE id = ?");
$stmt->bind_param("sssssiiiiiisi", $employee_id, $name, $email, $phone, $address, $department_id, $designation_id, $shift_id, $salary_type_id, $location_id, $joining_date, $status, $id);
$stmt->execute();
$stmt->close();

header("Location: index.php?success=Staff member updated successfully");
exit;
?>

