<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

layout_start('Add Order Status');
render_form('store.php');
form_field('Status Name', 'name', 'text', '', true);
form_field('Color', 'color', 'color', '#64748b', true);
form_field('Sequence', 'sequence', 'number', '0', true, ['min' => 0, 'help' => 'Lower numbers appear first']);
form_checkbox('Active', 'status', true);
form_buttons('Save Order Status', 'index.php');
render_form_end();
layout_end();
?>

