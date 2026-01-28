<?php
/**
 * Reusable UI Components
 */

/**
 * Render Table Container with consistent structure
 */
function render_table($title, $addUrl, $addText, $columns, $rowsHtml, $emptyIcon = '📋', $emptyText = 'No records found') {
    ?>
    <div class="table-container">
        <div class="table-header">
            <h2 class="table-title"><?= htmlspecialchars($title) ?></h2>
            <div class="table-actions">
                <a href="<?= htmlspecialchars($addUrl) ?>" class="btn-primary">+ <?= htmlspecialchars($addText) ?></a>
            </div>
        </div>

        <?php if (!empty($rowsHtml)): ?>
        <table class="data-table">
            <thead>
                <tr>
                    <?php foreach ($columns as $col): ?>
                    <th><?= htmlspecialchars($col) ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?= $rowsHtml ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="table-empty">
            <div class="table-empty-icon"><?= $emptyIcon ?></div>
            <div class="table-empty-text"><?= htmlspecialchars($emptyText) ?>. <a href="<?= htmlspecialchars($addUrl) ?>">Add your first record</a></div>
        </div>
        <?php endif; ?>
    </div>
    <?php
}

/**
 * Render Form Container
 */
function render_form($action, $method = 'POST', $maxWidth = 600) {
    echo '<div class="table-container">';
    echo '<form action="' . htmlspecialchars($action) . '" method="' . htmlspecialchars($method) . '" style="max-width: ' . $maxWidth . 'px;">';
}

function render_form_end($cancelUrl = 'index.php') {
    echo '</form>';
    echo '</div>';
}

/**
 * Form Field Component
 */
function form_field($label, $name, $type = 'text', $value = '', $required = false, $attrs = []) {
    $id = $name;
    $placeholder = $attrs['placeholder'] ?? '';
    $help = $attrs['help'] ?? '';
    
    echo '<div style="margin-bottom: 20px;">';
    echo '<label for="' . htmlspecialchars($id) . '" style="display: block; font-weight: 600; margin-bottom: 8px; color: #4a4f55;">';
    echo htmlspecialchars($label);
    if ($required) echo ' *';
    echo '</label>';
    
    if ($type === 'textarea') {
        $rows = $attrs['rows'] ?? 3;
        echo '<textarea id="' . htmlspecialchars($id) . '" name="' . htmlspecialchars($name) . '"';
        if ($required) echo ' required';
        echo ' rows="' . $rows . '" style="width: 100%; padding: 12px 14px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 1rem; resize: vertical;">';
        echo htmlspecialchars($value);
        echo '</textarea>';
    } elseif ($type === 'select') {
        echo '<select id="' . htmlspecialchars($id) . '" name="' . htmlspecialchars($name) . '"';
        if ($required) echo ' required';
        echo ' style="width: 100%; padding: 12px 14px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 1rem;">';
        if (isset($attrs['placeholder'])) {
            echo '<option value="">' . htmlspecialchars($attrs['placeholder']) . '</option>';
        }
        if (isset($attrs['options'])) {
            foreach ($attrs['options'] as $optValue => $optLabel) {
                $selected = ($value == $optValue) ? ' selected' : '';
                echo '<option value="' . htmlspecialchars($optValue) . '"' . $selected . '>' . htmlspecialchars($optLabel) . '</option>';
            }
        }
        echo '</select>';
    } else {
        echo '<input type="' . htmlspecialchars($type) . '" id="' . htmlspecialchars($id) . '" name="' . htmlspecialchars($name) . '"';
        if ($type !== 'password') echo ' value="' . htmlspecialchars($value) . '"';
        if ($required) echo ' required';
        if ($placeholder) echo ' placeholder="' . htmlspecialchars($placeholder) . '"';
        if (isset($attrs['maxlength'])) echo ' maxlength="' . intval($attrs['maxlength']) . '"';
        if (isset($attrs['min'])) echo ' min="' . intval($attrs['min']) . '"';
        echo ' style="width: 100%; padding: 12px 14px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 1rem;">';
    }
    
    if ($help) {
        echo '<small style="color: #64748b; font-size: 12px; margin-top: 4px; display: block;">' . htmlspecialchars($help) . '</small>';
    }
    
    echo '</div>';
}

/**
 * Checkbox Component
 */
function form_checkbox($label, $name, $checked = false, $value = '1') {
    echo '<div style="margin-bottom: 20px;">';
    echo '<label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">';
    echo '<input type="checkbox" name="' . htmlspecialchars($name) . '" value="' . htmlspecialchars($value) . '"';
    if ($checked) echo ' checked';
    echo ' style="width: auto;">';
    echo '<span style="font-weight: 500; color: #4a4f55;">' . htmlspecialchars($label) . '</span>';
    echo '</label>';
    echo '</div>';
}

/**
 * Form Buttons
 */
function form_buttons($submitText = 'Save', $cancelUrl = 'index.php', $cancelText = 'Cancel') {
    echo '<div style="display: flex; gap: 12px;">';
    echo '<button type="submit" class="btn-primary">' . htmlspecialchars($submitText) . '</button>';
    echo '<a href="' . htmlspecialchars($cancelUrl) . '" class="btn-secondary">' . htmlspecialchars($cancelText) . '</a>';
    echo '</div>';
}

/**
 * Table Row Components
 */
function table_row_user($name, $subtitle = '', $initial = null) {
    if ($initial === null) $initial = strtoupper(substr($name, 0, 1));
    $html = '<td>';
    $html .= '<div class="table-cell-user">';
    $html .= '<div class="table-avatar">' . htmlspecialchars($initial) . '</div>';
    $html .= '<div class="table-user-info">';
    $html .= '<div class="table-user-name">' . htmlspecialchars($name) . '</div>';
    if ($subtitle) {
        $html .= '<div class="table-user-email">' . htmlspecialchars($subtitle) . '</div>';
    }
    $html .= '</div></div></td>';
    return $html;
}

function table_status_badge($status) {
    $isActive = is_bool($status) ? $status : ($status == 1 || strtolower($status) === 'active');
    $html = '<td><span class="status-badge ' . ($isActive ? 'active' : 'inactive') . '">' . ($isActive ? 'Active' : 'Inactive') . '</span></td>';
    return $html;
}

function table_date($date, $format = 'd/m/y') {
    $formatted = $date ? date($format, strtotime($date)) : 'N/A';
    $html = '<td><span class="table-date">' . htmlspecialchars($formatted) . '</span></td>';
    return $html;
}

function table_actions($editUrl, $deleteUrl, $deleteConfirm = 'Are you sure?') {
    $html = '<td>';
    $html .= '<a href="' . htmlspecialchars($editUrl) . '" class="table-action-btn">Edit</a> ';
    $html .= '<a href="' . htmlspecialchars($deleteUrl) . '" class="table-action-btn danger" onclick="return confirm(\'' . htmlspecialchars($deleteConfirm) . '\')">Delete</a>';
    $html .= '</td>';
    return $html;
}
?>
