<?php
$id = $_POST['id'];
$product = $_POST['name'];
$quantity = $_POST['quantity'];
$price = $_POST['price'];

$query = "UPDATE products ". 
         "SET product_name=? , quantity= ? , price= ? ".
         "WHERE id= ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('sidi', $product, $quantity,$price,$id);
$result = $stmt->execute();
if(!$result){
    echo "DATABASE ERROR". $conn->error;
}
else{
    $success = true;
    header("Location: /inventory_system/display?success=".($success ? 1 : 0));
    exit;
}