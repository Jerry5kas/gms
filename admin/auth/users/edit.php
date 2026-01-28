<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

$id = $_GET['id'] ?? 0;
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if (!$row) {
    header("Location: index.php?error=User not found");
    exit;
}

$roles = $conn->query("SELECT * FROM roles WHERE status = 1 ORDER BY name");
$roleOptions = [];
while($role = $roles->fetch_assoc()) {
    $roleOptions[$role['id']] = $role['name'];
}

layout_start('Edit User');
render_form('update.php');
echo '<input type="hidden" name="id" value="' . $row['id'] . '">';
form_field('Username', 'username', 'text', $row['username'] ?? '', false);
form_field('Email', 'email', 'email', $row['email'] ?? '', true);
form_field('New Password (leave blank to keep current)', 'password', 'password', '', false);
form_field('Role', 'role_id', 'select', $row['role_id'] ?? '', false, ['placeholder' => 'Select Role', 'options' => $roleOptions]);
form_checkbox('Active', 'status', $row['status'] == 1);
form_buttons('Update User', 'index.php');
render_form_end();
layout_end();
?>

