<?php
include('../../middleware/auth_check.php');
include('../../config/db.php');
include('../../includes/layout.php');
include('../../includes/components.php');

layout_start('Add Department');
render_form('store.php');
form_field('Department Name', 'name', 'text', '', true);
form_field('Description', 'description', 'textarea', '', false);
form_checkbox('Active', 'status', true);
form_buttons('Save Department', 'index.php');
render_form_end();
layout_end();
?>
