<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

$roles = $conn->query("SELECT * FROM roles WHERE status = 1 ORDER BY name");
$roleOptions = [];
while($role = $roles->fetch_assoc()) {
    $roleOptions[$role['id']] = $role['name'];
}

layout_start('Add User');
render_form('store.php');
form_field('Username', 'username', 'text', '', false);
form_field('Email', 'email', 'email', '', true);
form_field('Password', 'password', 'password', '', true);
form_field('Role', 'role_id', 'select', '', false, ['placeholder' => 'Select Role', 'options' => $roleOptions]);
form_checkbox('Active', 'status', true);
form_buttons('Save User', 'index.php');
render_form_end();
layout_end();
?>

