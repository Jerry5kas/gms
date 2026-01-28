<?php
$conn = new mysqli("localhost", "root", "", "garments");

if ($conn->connect_error) {
    die("Database connection failed");
}
?>
