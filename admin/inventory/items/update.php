<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$id = $_POST['id'] ?? 0;
$name = trim($_POST['name'] ?? '');
$code = trim($_POST['code'] ?? '');
$category_id = !empty($_POST['category_id']) ? intval($_POST['category_id']) : null;
$unit_id = !empty($_POST['unit_id']) ? intval($_POST['unit_id']) : null;
$current_stock = floatval($_POST['current_stock'] ?? 0);
$status = isset($_POST['status']) ? 1 : 0;

if (empty($name) || empty($id)) {
    header("Location: edit.php?id=" . $id . "&error=Item name is required");
    exit;
}

$stmt = $conn->prepare("UPDATE inventory_items SET name = ?, code = ?, category_id = ?, unit_id = ?, current_stock = ?, status = ? WHERE id = ?");
$stmt->bind_param("ssiidii", $name, $code, $category_id, $unit_id, $current_stock, $status, $id);
$stmt->execute();
$stmt->close();

header("Location: index.php?success=Item updated successfully");
exit;
?>

