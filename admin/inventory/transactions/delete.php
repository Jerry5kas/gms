<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$id = $_GET['id'] ?? 0;
$item_id = $_GET['item_id'] ?? 0;

if ($id > 0 && $item_id > 0) {
    // Get transaction details to reverse the stock change
    $getStmt = $conn->prepare("SELECT transaction_type, quantity FROM stock_transactions WHERE id = ? AND item_id = ?");
    $getStmt->bind_param("ii", $id, $item_id);
    $getStmt->execute();
    $result = $getStmt->get_result();
    $transaction = $result->fetch_assoc();
    $getStmt->close();

    if ($transaction) {
        // Start transaction
        $conn->begin_transaction();

        try {
            // Reverse stock change
            if ($transaction['transaction_type'] === 'IN' || $transaction['transaction_type'] === 'ADJUSTMENT') {
                $reverseStmt = $conn->prepare("UPDATE inventory_items SET current_stock = current_stock - ? WHERE id = ?");
            } else { // OUT
                $reverseStmt = $conn->prepare("UPDATE inventory_items SET current_stock = current_stock + ? WHERE id = ?");
            }
            $reverseStmt->bind_param("di", $transaction['quantity'], $item_id);
            $reverseStmt->execute();
            $reverseStmt->close();

            // Delete transaction
            $deleteStmt = $conn->prepare("DELETE FROM stock_transactions WHERE id = ? AND item_id = ?");
            $deleteStmt->bind_param("ii", $id, $item_id);
            $deleteStmt->execute();
            $deleteStmt->close();

            $conn->commit();
            header("Location: index.php?item_id=" . $item_id . "&success=Transaction deleted successfully");
        } catch (Exception $e) {
            $conn->rollback();
            header("Location: index.php?item_id=" . $item_id . "&error=Transaction deletion failed: " . $e->getMessage());
        }
    } else {
        header("Location: index.php?item_id=" . $item_id . "&error=Transaction not found");
    }
} else {
    header("Location: ../items/index.php?error=Invalid parameters");
}
exit;
?>

