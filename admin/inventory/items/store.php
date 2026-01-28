<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$name = trim($_POST['name'] ?? '');
$code = trim($_POST['code'] ?? '');
$category_id = !empty($_POST['category_id']) ? intval($_POST['category_id']) : null;
$unit_id = !empty($_POST['unit_id']) ? intval($_POST['unit_id']) : null;
$current_stock = floatval($_POST['current_stock'] ?? 0);
$status = isset($_POST['status']) ? 1 : 0;

if (empty($name)) {
    header("Location: create.php?error=Item name is required");
    exit;
}

$stmt = $conn->prepare("INSERT INTO inventory_items (name, code, category_id, unit_id, current_stock, status) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssiidi", $name, $code, $category_id, $unit_id, $current_stock, $status);
$stmt->execute();
$stmt->close();

header("Location: index.php?success=Item created successfully");
exit;
?>

