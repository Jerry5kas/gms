<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$id = $_POST['id'] ?? 0;
$item_id = intval($_POST['item_id'] ?? 0);
$transaction_type = trim($_POST['transaction_type'] ?? '');
$quantity = floatval($_POST['quantity'] ?? 0);
$reference_type = trim($_POST['reference_type'] ?? '');
$reference_id = !empty($_POST['reference_id']) ? intval($_POST['reference_id']) : null;
$notes = trim($_POST['notes'] ?? '');
$old_quantity = floatval($_POST['old_quantity'] ?? 0);
$old_type = trim($_POST['old_type'] ?? '');

if (empty($item_id) || empty($transaction_type) || empty($quantity) || empty($id)) {
    header("Location: edit.php?id=" . $id . "&item_id=" . $item_id . "&error=Item, Transaction Type and Quantity are required");
    exit;
}

// Start transaction
$conn->begin_transaction();

try {
    // Reverse old transaction effect
    if ($old_type === 'IN' || $old_type === 'ADJUSTMENT') {
        $reverseStmt = $conn->prepare("UPDATE inventory_items SET current_stock = current_stock - ? WHERE id = ?");
    } else { // OUT
        $reverseStmt = $conn->prepare("UPDATE inventory_items SET current_stock = current_stock + ? WHERE id = ?");
    }
    $reverseStmt->bind_param("di", $old_quantity, $item_id);
    $reverseStmt->execute();
    $reverseStmt->close();

    // Update transaction
    $stmt = $conn->prepare("UPDATE stock_transactions SET transaction_type = ?, quantity = ?, reference_type = ?, reference_id = ?, notes = ? WHERE id = ? AND item_id = ?");
    $stmt->bind_param("sdsisii", $transaction_type, $quantity, $reference_type, $reference_id, $notes, $id, $item_id);
    $stmt->execute();
    $stmt->close();

    // Apply new transaction effect
    if ($transaction_type === 'IN' || $transaction_type === 'ADJUSTMENT') {
        $updateStmt = $conn->prepare("UPDATE inventory_items SET current_stock = current_stock + ? WHERE id = ?");
    } else { // OUT
        $updateStmt = $conn->prepare("UPDATE inventory_items SET current_stock = current_stock - ? WHERE id = ?");
    }
    $updateStmt->bind_param("di", $quantity, $item_id);
    $updateStmt->execute();
    $updateStmt->close();

    $conn->commit();
    header("Location: index.php?item_id=" . $item_id . "&success=Transaction updated successfully");
} catch (Exception $e) {
    $conn->rollback();
    header("Location: edit.php?id=" . $id . "&item_id=" . $item_id . "&error=Transaction update failed: " . $e->getMessage());
}
exit;
?>

