<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

layout_start('Add Shift');
render_form('store.php');
form_field('Shift Name', 'name', 'text', '', true);
echo '<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 20px;">';
form_field('Start Time', 'start_time', 'time', '', true);
form_field('End Time', 'end_time', 'time', '', true);
echo '</div>';
form_checkbox('Active', 'status', true);
form_buttons('Save Shift', 'index.php');
render_form_end();
layout_end();
?>

