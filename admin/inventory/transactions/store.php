<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$item_id = intval($_POST['item_id'] ?? 0);
$transaction_type = trim($_POST['transaction_type'] ?? '');
$quantity = floatval($_POST['quantity'] ?? 0);
$reference_type = trim($_POST['reference_type'] ?? '');
$reference_id = !empty($_POST['reference_id']) ? intval($_POST['reference_id']) : null;
$notes = trim($_POST['notes'] ?? '');
$created_by = $_SESSION['user_id'] ?? null;

if (empty($item_id) || empty($transaction_type) || empty($quantity)) {
    header("Location: create.php?item_id=" . $item_id . "&error=Item, Transaction Type and Quantity are required");
    exit;
}

// Start transaction
$conn->begin_transaction();

try {
    // Insert transaction
    $stmt = $conn->prepare("INSERT INTO stock_transactions (item_id, transaction_type, quantity, reference_type, reference_id, notes, created_by) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isdsisi", $item_id, $transaction_type, $quantity, $reference_type, $reference_id, $notes, $created_by);
    $stmt->execute();
    $stmt->close();

    // Update item stock
    if ($transaction_type === 'IN' || $transaction_type === 'ADJUSTMENT') {
        $updateStmt = $conn->prepare("UPDATE inventory_items SET current_stock = current_stock + ? WHERE id = ?");
    } else { // OUT
        $updateStmt = $conn->prepare("UPDATE inventory_items SET current_stock = current_stock - ? WHERE id = ?");
    }
    $updateStmt->bind_param("di", $quantity, $item_id);
    $updateStmt->execute();
    $updateStmt->close();

    $conn->commit();
    header("Location: index.php?item_id=" . $item_id . "&success=Transaction created successfully");
} catch (Exception $e) {
    $conn->rollback();
    header("Location: create.php?item_id=" . $item_id . "&error=Transaction failed: " . $e->getMessage());
}
exit;
?>

