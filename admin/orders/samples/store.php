<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$client_id = intval($_POST['client_id'] ?? 0);
$sample_date = $_POST['sample_date'] ?? '';
$description = trim($_POST['description'] ?? '');
$status = trim($_POST['status'] ?? 'Pending');

if (empty($client_id) || empty($sample_date)) {
    header("Location: create.php?error=Client and Sample Date are required");
    exit;
}

$stmt = $conn->prepare("INSERT INTO sample_orders (client_id, sample_date, description, status) VALUES (?, ?, ?, ?)");
$stmt->bind_param("isss", $client_id, $sample_date, $description, $status);
$stmt->execute();
$stmt->close();

header("Location: index.php?success=Sample order created successfully");
exit;
?>

