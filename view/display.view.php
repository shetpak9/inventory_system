<?php
$query = "SELECT * FROM products";
$result = $conn->query($query);
?>
<div class="main">
    <div class="background_image">
    </div>
    <div class="container">
        <h2 class="header"><?= $h2 ?></h2>
        <br>
        <table>
            <tr>
                <th>ID</th>
                <th>NAME</th>
                <th>QUANTITY</th>
                <th>PRICE</th>
                <th>TOTAL</th>
                <th>ACTION</th>
            </tr>
<?php while($row = $result->fetch_assoc()):
    $total = $row['quantity'] * $row['price'];
?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['product_name'] ?></td>
                <td><?= $row['quantity'] ?></td>
                <td><?= $row['price'] ?></td>
                <td><?= $total ?></td>
                <td>
                    <a href="edit?id=<?php echo $row['id']; ?>">Edit</a>
                    <a href="delete?id=<?php echo $row['id']; ?>">Delete</a>
                </td>
            </tr>
<?php endwhile ?>
        </table>
    </div>
<?php 
$success = $_GET['success'] ?? '';
if($success == 1):?>
    <div class="fade_mess">
        Product Updated  
    </div>
<?php endif?>
</div>
<script>
  // Check if there are query parameters
  if (window.location.search) {
    // Remove query parameters without reloading
    const cleanUrl = window.location.origin + window.location.pathname;
    window.history.replaceState({}, document.title, cleanUrl);
  }
</script>
