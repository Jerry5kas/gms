<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$id = $_GET['id'] ?? 0;
$client_id = $_GET['client_id'] ?? 0;

if ($id > 0 && $client_id > 0) {
    $stmt = $conn->prepare("DELETE FROM client_documents WHERE id = ? AND client_id = ?");
    $stmt->bind_param("ii", $id, $client_id);
    $stmt->execute();
    $stmt->close();
}

header("Location: index.php?client_id=" . $client_id . "&success=Document deleted successfully");
exit;
?>

