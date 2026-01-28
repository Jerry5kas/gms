<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

layout_start('Add Inventory Category');
render_form('store.php');
form_field('Category Name', 'name', 'text', '', true);
form_field('Description', 'description', 'textarea', '', false, ['rows' => 3]);
form_checkbox('Active', 'status', true);
form_buttons('Save Category', 'index.php');
render_form_end();
layout_end();
?>

