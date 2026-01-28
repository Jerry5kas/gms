# 📋 Modern Table Component Guide

This guide shows how to use the modern table component for all CRUD operations in the Garments GMS system.

## 🎨 Design Features

- Clean white card container
- Avatar/Initials display
- Status badges (Active/Inactive/Online/Offline)
- Hover effects on rows
- Action buttons (Edit/Delete)
- Responsive design
- Empty state handling

## 📝 Basic Table Structure

```php
<?php
include('../../middleware/auth_check.php');
include('../../config/db.php');
include('../../includes/header.php');
include('../../includes/sidebar.php');

$result = $conn->query("SELECT * FROM your_table ORDER BY id DESC");
?>

<div class="main">
    <div class="main-header">
        <h1>Your Module Name</h1>
    </div>

    <div class="table-container">
        <div class="table-header">
            <h2 class="table-title">Your Table Title</h2>
            <div class="table-actions">
                <a href="create.php" class="btn-primary">+ Add New</a>
            </div>
        </div>

        <?php if ($result && $result->num_rows > 0): ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Column 1</th>
                    <th>Column 2</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): 
                    $initial = strtoupper(substr($row['name'], 0, 1));
                    $status = $row['status'] ? 'active' : 'inactive';
                    $createdDate = date('d/m/y', strtotime($row['created_at'] ?? 'now'));
                ?>
                <tr>
                    <td>
                        <div class="table-cell-user">
                            <div class="table-avatar"><?= $initial ?></div>
                            <div class="table-user-info">
                                <div class="table-user-name"><?= htmlspecialchars($row['name']) ?></div>
                                <div class="table-user-email">ID: <?= $row['id'] ?></div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="table-date"><?= htmlspecialchars($row['field']) ?></span>
                    </td>
                    <td>
                        <span class="status-badge <?= $status ?>"><?= ucfirst($status) ?></span>
                    </td>
                    <td>
                        <a href="edit.php?id=<?= $row['id'] ?>" class="table-action-btn">Edit</a>
                        <a href="delete.php?id=<?= $row['id'] ?>" class="table-action-btn danger" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="table-empty">
            <div class="table-empty-icon">📋</div>
            <div class="table-empty-text">No records found. <a href="create.php">Add your first record</a></div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include('../../includes/footer.php'); ?>
```

## 🎯 CSS Classes Reference

### Container Classes
- `.table-container` - Main white card container
- `.table-header` - Header with title and actions
- `.table-title` - Table title
- `.table-actions` - Action buttons container

### Button Classes
- `.btn-primary` - Primary action button (Add, Create)
- `.btn-secondary` - Secondary button
- `.table-action-btn` - Edit/View button
- `.table-action-btn.danger` - Delete button

### Table Classes
- `.data-table` - Main table
- `.table-cell-user` - Cell with avatar and user info
- `.table-avatar` - Avatar/Initials circle
- `.table-user-info` - User info container
- `.table-user-name` - Name/Title text
- `.table-user-email` - Subtitle/Email text

### Status Classes
- `.status-badge` - Base status badge
- `.status-badge.active` / `.status-badge.online` - Green badge
- `.status-badge.inactive` / `.status-badge.offline` - Grey badge
- `.status-badge.pending` - Yellow badge
- `.status-badge.completed` - Blue badge

### Other Classes
- `.table-date` - Date formatting
- `.table-function` - Function/Role display container
- `.table-function-primary` - Primary function text
- `.table-function-secondary` - Secondary function text
- `.table-empty` - Empty state container
- `.table-empty-icon` - Empty state icon
- `.table-empty-text` - Empty state text

## 📋 Examples

### Example 1: Simple Table (Locations)
See: `admin/locations/index.php`

### Example 2: Table with Description (Departments)
See: `admin/departments/index.php`

### Example 3: Table with Function/Role
```php
<td>
    <div class="table-function">
        <div class="table-function-primary">Manager</div>
        <div class="table-function-secondary">Organization</div>
    </div>
</td>
```

### Example 4: Table with Date
```php
<td>
    <span class="table-date"><?= date('d/m/y', strtotime($row['date'])) ?></span>
</td>
```

## ✅ Checklist for New CRUD Tables

- [ ] Include header, sidebar, footer
- [ ] Use `.table-container` for main wrapper
- [ ] Add `.table-header` with title and action button
- [ ] Use `.data-table` for table element
- [ ] Add avatar/initial for first column (if applicable)
- [ ] Use `.status-badge` for status columns
- [ ] Add `.table-action-btn` for Edit/Delete
- [ ] Include empty state with `.table-empty`
- [ ] Use proper date formatting with `.table-date`
- [ ] Escape all output with `htmlspecialchars()`
- [ ] Add confirmation for delete actions

## 🎨 Customization

### Change Avatar Colors
Edit `.table-avatar` in `assets/css/style.css`:
```css
.table-avatar {
  background: #your-color;
}
```

### Add More Status Types
Add new status badge classes:
```css
.status-badge.your-status {
  background: #your-bg-color;
  color: #your-text-color;
}
```

### Custom Date Format
Change date format in PHP:
```php
$date = date('d M Y', strtotime($row['date'])); // 28 Jan 2026
$date = date('Y-m-d', strtotime($row['date'])); // 2026-01-28
```

---

**Note**: All future CRUD tables should follow this design pattern for consistency across the application.

