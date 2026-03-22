<?php
$title = "UPDATE RECORD";
$h2 ="UPDATE RECORD";

$id = $_GET['id'];
$query = "SELECT * FROM products ".
         "WHERE id=?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

require 'view/partial/header.php';
require 'view/partial/navs.php';
require 'view/edit.view.php';