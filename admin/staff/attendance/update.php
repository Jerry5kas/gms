<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$id = $_POST['id'] ?? 0;
$staff_id = intval($_POST['staff_id'] ?? 0);
$date = $_POST['date'] ?? '';
$shift_id = !empty($_POST['shift_id']) ? intval($_POST['shift_id']) : null;
$check_in = !empty($_POST['check_in']) ? $_POST['check_in'] : null;
$check_out = !empty($_POST['check_out']) ? $_POST['check_out'] : null;
$overtime_hours = floatval($_POST['overtime_hours'] ?? 0);
$status = isset($_POST['status']) ? 1 : 0;

if (empty($staff_id) || empty($date) || empty($id)) {
    header("Location: edit.php?id=" . $id . "&error=Staff and Date are required");
    exit;
}

$stmt = $conn->prepare("UPDATE attendance SET staff_id = ?, date = ?, shift_id = ?, check_in = ?, check_out = ?, overtime_hours = ?, status = ? WHERE id = ?");
$stmt->bind_param("issisdi", $staff_id, $date, $shift_id, $check_in, $check_out, $overtime_hours, $status, $id);
$stmt->execute();
$stmt->close();

header("Location: index.php?success=Attendance record updated successfully");
exit;
?>

