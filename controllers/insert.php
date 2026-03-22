<?php
if($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_POST['submit'])){
    $product = $_POST['product'];
    $qty = $_POST['qty'];
    $price = $_POST['price'];

    $query = "INSERT INTO products ".
             "(product_name, quantity, price) ".
             "VALUES (?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('sss',$product,$qty,$price);
    $result = $stmt->execute();
    if(!$result){
        echo "DATABASE ERROR: ". $conn->error;
    }
    else{
        $success = true;
        header("Location: /inventory_system/?success=".($success ? 1 : 0));
        exit;
    }
}
