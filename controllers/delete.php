<?php
$id = $_GET['id'];
$query = "DELETE FROM products ".
         "WHERE id=?";

$stmt = $conn->prepare($query);
$stmt->bind_param('i', $id);
$stmt->execute();

header("Location: /inventory_system/display");
exit;
?>