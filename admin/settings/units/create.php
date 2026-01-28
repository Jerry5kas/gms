<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

layout_start('Add Unit');
render_form('store.php');
form_field('Unit Name', 'name', 'text', '', true);
form_field('Symbol', 'symbol', 'text', '', true, ['maxlength' => 10]);
form_checkbox('Active', 'status', true);
form_buttons('Save Unit', 'index.php');
render_form_end();
layout_end();
?>

