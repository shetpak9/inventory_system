<?php
$host = 'localhost';
$username = 'root';
$pw = "";
$database = "inventory_system";

$conn = new mysqli($host, $username, $pw, $database);
if(!$conn){
    echo "Database error: ". $conn->error;
    exit;
}
?>