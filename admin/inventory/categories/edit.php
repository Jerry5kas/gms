<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

$id = $_GET['id'] ?? 0;
$stmt = $conn->prepare("SELECT * FROM inventory_categories WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if (!$row) {
    header("Location: index.php?error=Category not found");
    exit;
}

layout_start('Edit Inventory Category');
render_form('update.php');
echo '<input type="hidden" name="id" value="' . $row['id'] . '">';
form_field('Category Name', 'name', 'text', $row['name'], true);
form_field('Description', 'description', 'textarea', $row['description'] ?? '', false, ['rows' => 3]);
form_checkbox('Active', 'status', $row['status'] == 1);
form_buttons('Update Category', 'index.php');
render_form_end();
layout_end();
?>

