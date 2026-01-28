<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$staff_id = intval($_POST['staff_id'] ?? 0);
$date = $_POST['date'] ?? '';
$shift_id = !empty($_POST['shift_id']) ? intval($_POST['shift_id']) : null;
$check_in = !empty($_POST['check_in']) ? $_POST['check_in'] : null;
$check_out = !empty($_POST['check_out']) ? $_POST['check_out'] : null;
$overtime_hours = floatval($_POST['overtime_hours'] ?? 0);
$status = isset($_POST['status']) ? 1 : 0;

if (empty($staff_id) || empty($date)) {
    header("Location: create.php?error=Staff and Date are required");
    exit;
}

$stmt = $conn->prepare("INSERT INTO attendance (staff_id, date, shift_id, check_in, check_out, overtime_hours, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("issisdi", $staff_id, $date, $shift_id, $check_in, $check_out, $overtime_hours, $status);
$stmt->execute();
$stmt->close();

header("Location: index.php?success=Attendance record created successfully");
exit;
?>

