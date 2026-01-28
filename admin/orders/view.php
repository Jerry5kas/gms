<?php
include('../../middleware/auth_check.php');
include('../../config/db.php');

$order_id = $_GET['id'];

$order = $conn->query("SELECT * FROM orders WHERE id=$order_id")->fetch_assoc();
?>

<h2>Order: <?= $order['order_no'] ?></h2>
<p>Status: <?= $order['status'] ?></p>

<a href="styles/create.php?order_id=<?= $order_id ?>">+ Add Style</a>
