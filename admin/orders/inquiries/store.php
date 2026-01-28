<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$client_id = intval($_POST['client_id'] ?? 0);
$inquiry_date = $_POST['inquiry_date'] ?? '';
$description = trim($_POST['description'] ?? '');
$status = trim($_POST['status'] ?? 'Pending');

if (empty($client_id) || empty($inquiry_date)) {
    header("Location: create.php?error=Client and Inquiry Date are required");
    exit;
}

$stmt = $conn->prepare("INSERT INTO order_inquiries (client_id, inquiry_date, description, status) VALUES (?, ?, ?, ?)");
$stmt->bind_param("isss", $client_id, $inquiry_date, $description, $status);
$stmt->execute();
$stmt->close();

header("Location: index.php?success=Inquiry created successfully");
exit;
?>

