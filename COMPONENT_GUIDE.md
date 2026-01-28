# 🎨 Component & Layout System Guide

## Overview

We now have a **unified layout system** and **reusable components** for consistent UI/UX across all pages.

---

## 📦 Layout System

### Basic Usage

```php
<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

layout_start('Page Title'); // Starts layout with page title
// Your content here
layout_end(); // Closes layout
?>
```

---

## 🧩 Components

### 1. Table Component

**Usage:**
```php
$rowsHtml = '';
while($row = $result->fetch_assoc()) {
    $rowsHtml .= '<tr>';
    table_row_user($row['name'], 'ID: ' . $row['id']);
    table_status_badge($row['status']);
    table_date($row['created_at']);
    table_actions('edit.php?id=' . $row['id'], 'delete.php?id=' . $row['id']);
    $rowsHtml .= '</tr>';
}

render_table(
    'Table Title',           // Title
    'create.php',            // Add button URL
    'Add New',               // Add button text
    ['Column 1', 'Column 2'], // Column headers
    $rowsHtml,               // Table rows HTML
    '📋',                    // Empty state icon
    'No records found'       // Empty state text
);
```

---

### 2. Form Components

**Form Container:**
```php
render_form('store.php'); // Start form
// Form fields here
render_form_end(); // End form
```

**Form Fields:**
```php
// Text input
form_field('Label', 'name', 'text', $value, true); // true = required

// Textarea
form_field('Description', 'description', 'textarea', $value, false, ['rows' => 3]);

// Select dropdown
form_field('Role', 'role_id', 'select', $value, true, [
    'placeholder' => 'Select Role',
    'options' => [1 => 'Admin', 2 => 'User']
]);

// Number input
form_field('Sequence', 'sequence', 'number', $value, true, ['min' => 0]);

// Time input
form_field('Start Time', 'start_time', 'time', $value, true);

// Color picker
form_field('Color', 'color', 'color', $value, true);

// With help text
form_field('Email', 'email', 'email', $value, true, [
    'placeholder' => 'user@example.com',
    'help' => 'Enter a valid email address'
]);
```

**Checkbox:**
```php
form_checkbox('Active', 'status', true); // true = checked
```

**Buttons:**
```php
form_buttons('Save', 'index.php', 'Cancel');
```

---

### 3. Table Row Components

**User Info Cell:**
```php
table_row_user('John Doe', 'ID: 123', 'J'); // Name, Subtitle, Initial (optional)
```

**Status Badge:**
```php
table_status_badge(1); // 1 or true = Active, 0 or false = Inactive
```

**Date Cell:**
```php
table_date($row['created_at'], 'd/m/y'); // Date, Format (optional)
```

**Action Buttons:**
```php
table_actions('edit.php?id=1', 'delete.php?id=1', 'Are you sure?');
```

---

## 📝 Complete Example

### Index Page (List View)
```php
<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

$result = $conn->query("SELECT * FROM table_name ORDER BY id DESC");

$rowsHtml = '';
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $rowsHtml .= '<tr>';
        table_row_user($row['name'], 'ID: ' . $row['id']);
        table_status_badge($row['status']);
        table_date($row['created_at']);
        table_actions('edit.php?id=' . $row['id'], 'delete.php?id=' . $row['id']);
        $rowsHtml .= '</tr>';
    }
}

layout_start('Page Title');
render_table('Table Title', 'create.php', 'Add New', 
    ['Column 1', 'Column 2', 'Column 3', 'Action'], 
    $rowsHtml, '📋', 'No records found');
layout_end();
?>
```

### Create Page
```php
<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

layout_start('Add New');
render_form('store.php');
form_field('Name', 'name', 'text', '', true);
form_checkbox('Active', 'status', true);
form_buttons('Save', 'index.php');
render_form_end();
layout_end();
?>
```

### Edit Page
```php
<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

$id = $_GET['id'] ?? 0;
$stmt = $conn->prepare("SELECT * FROM table_name WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if (!$row) {
    header("Location: index.php?error=Record not found");
    exit;
}

layout_start('Edit');
render_form('update.php');
echo '<input type="hidden" name="id" value="' . $row['id'] . '">';
form_field('Name', 'name', 'text', $row['name'], true);
form_checkbox('Active', 'status', $row['status'] == 1);
form_buttons('Update', 'index.php');
render_form_end();
layout_end();
?>
```

---

## ✅ Benefits

1. **Consistent UI/UX** - All pages look and behave the same
2. **Less Code** - Reusable components reduce duplication
3. **Easy Maintenance** - Change once, update everywhere
4. **Type Safety** - Consistent parameter patterns
5. **Faster Development** - Copy-paste templates

---

## 🔄 Migration Guide

To convert existing pages:

1. Replace `include('header.php')` and `include('sidebar.php')` with `layout_start('Title')`
2. Replace form HTML with `render_form()` and `form_field()` components
3. Replace table HTML with `render_table()` and table row components
4. Replace `include('footer.php')` with `layout_end()`

---

**All new pages should use this component system for consistency!**

