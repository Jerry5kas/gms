<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

layout_start('Add Payment Mode');
render_form('store.php');
form_field('Payment Mode Name', 'name', 'text', '', true);
form_checkbox('Active', 'status', true);
form_buttons('Save Payment Mode', 'index.php');
render_form_end();
layout_end();
?>

