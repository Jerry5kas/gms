<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');
include('../../../includes/layout.php');
include('../../../includes/components.php');

$item_id = $_GET['item_id'] ?? 0;

if (empty($item_id)) {
    // Show item selection if no item_id
    $items = $conn->query("SELECT id, name, code FROM inventory_items WHERE status = 1 ORDER BY name");
    
    layout_start('Stock Transactions');
    echo '<div class="table-container">';
    echo '<h2 style="margin-bottom: 20px;">Select an Item to View Transactions</h2>';
    
    if ($items && $items->num_rows > 0) {
        echo '<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 15px;">';
        while($item = $items->fetch_assoc()) {
            echo '<a href="index.php?item_id=' . $item['id'] . '" style="display: block; padding: 20px; border: 1px solid #d1d5db; border-radius: 8px; text-decoration: none; color: inherit; transition: all 0.2s;">';
            echo '<div style="font-weight: 600; margin-bottom: 5px;">' . htmlspecialchars($item['name']) . '</div>';
            echo '<div style="color: #64748b; font-size: 14px;">' . htmlspecialchars($item['code'] ?? 'N/A') . '</div>';
            echo '</a>';
        }
        echo '</div>';
    } else {
        echo '<p>No items found. <a href="../items/index.php">Add an item first</a></p>';
    }
    
    echo '</div>';
    layout_end();
    exit;
}

// Get item info
$itemStmt = $conn->prepare("SELECT name, code FROM inventory_items WHERE id = ?");
$itemStmt->bind_param("i", $item_id);
$itemStmt->execute();
$itemResult = $itemStmt->get_result();
$item = $itemResult->fetch_assoc();
$itemStmt->close();

$result = $conn->query("
    SELECT st.*, 
           u.username as created_by_name
    FROM stock_transactions st
    LEFT JOIN users u ON st.created_by = u.id
    WHERE st.item_id = $item_id
    ORDER BY st.created_at DESC
");

$rowsHtml = '';
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $typeColor = $row['transaction_type'] === 'IN' ? '#10b981' : '#ef4444';
        $rowsHtml .= '<tr>';
        $rowsHtml .= '<td><span class="status-badge" style="background-color: ' . $typeColor . ';">' . htmlspecialchars($row['transaction_type']) . '</span></td>';
        $rowsHtml .= '<td><span class="table-date">' . number_format($row['quantity'], 2) . '</span></td>';
        $rowsHtml .= '<td><span class="table-date">' . htmlspecialchars($row['reference_type'] ?? 'N/A') . '</span></td>';
        $rowsHtml .= '<td><span class="table-date">' . htmlspecialchars($row['notes'] ?? 'N/A') . '</span></td>';
        $rowsHtml .= '<td><span class="table-date">' . htmlspecialchars($row['created_by_name'] ?? 'System') . '</span></td>';
        $rowsHtml .= table_date($row['created_at'] ?? 'now');
        $rowsHtml .= table_actions('edit.php?item_id=' . $item_id . '&id=' . $row['id'], 'delete.php?item_id=' . $item_id . '&id=' . $row['id'], 'Are you sure you want to delete this transaction?');
        $rowsHtml .= '</tr>';
    }
}

layout_start('Stock Transactions - ' . ($item['name'] ?? ''));
echo '<div style="margin-bottom: 20px;"><a href="../items/index.php" class="btn-secondary">← Back to Items</a></div>';
render_table('Transactions for: ' . htmlspecialchars($item['name'] ?? 'Item'), 'create.php?item_id=' . $item_id, 'Add Transaction', 
    ['Type', 'Quantity', 'Reference', 'Notes', 'Created By', 'Date', 'Action'], 
    $rowsHtml, '📊', 'No transactions found');
layout_end();
?>

