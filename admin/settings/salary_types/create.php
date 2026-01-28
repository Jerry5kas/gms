<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

layout_start('Add Salary Type');
render_form('store.php');
form_field('Salary Type Name', 'name', 'text', '', true);
form_field('Description', 'description', 'textarea', '', false, ['rows' => 3]);
form_checkbox('Active', 'status', true);
form_buttons('Save Salary Type', 'index.php');
render_form_end();
layout_end();
?>

