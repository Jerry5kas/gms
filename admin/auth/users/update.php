<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$id = $_POST['id'] ?? 0;
$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$role_id = !empty($_POST['role_id']) ? intval($_POST['role_id']) : null;
$status = isset($_POST['status']) ? 1 : 0;

if (empty($email) || empty($id)) {
    header("Location: edit.php?id=" . $id . "&error=Email is required");
    exit;
}

if (!empty($password)) {
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE users SET username = ?, email = ?, password = ?, role_id = ?, status = ? WHERE id = ?");
    $stmt->bind_param("sssiii", $username, $email, $hashedPassword, $role_id, $status, $id);
} else {
    $stmt = $conn->prepare("UPDATE users SET username = ?, email = ?, role_id = ?, status = ? WHERE id = ?");
    $stmt->bind_param("ssiii", $username, $email, $role_id, $status, $id);
}

$stmt->execute();
$stmt->close();

header("Location: index.php?success=User updated successfully");
exit;
?>

