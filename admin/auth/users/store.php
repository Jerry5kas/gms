<?php
include('../../../middleware/auth_check.php');
include('../../../config/db.php');

$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$role_id = !empty($_POST['role_id']) ? intval($_POST['role_id']) : null;
$status = isset($_POST['status']) ? 1 : 0;

if (empty($email) || empty($password)) {
    header("Location: create.php?error=Email and password are required");
    exit;
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (username, email, password, role_id, status) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssii", $username, $email, $hashedPassword, $role_id, $status);
$stmt->execute();
$stmt->close();

header("Location: index.php?success=User created successfully");
exit;
?>

