
<div class="main">
    <div class="background_image">
    </div>
    <div class="container">
        <h2 class="header"><?= $h2 ?></h2></BR>
        <form method="POST" action="update">
            <input type="hidden" name="id" value="<?= $row['id'] ?>">
            Name: <br>
            <input type="text" name="name" value="<?= $row['product_name'] ?>"><br><br>
            Quantity: <br>
            <input type="number" name="quantity" value="<?= $row['quantity'] ?>"><br><br>
            Price: <br>
            <input type="number" step="0.1" name="price" value="<?= $row['price'] ?>"><br><br>
            <div class="btn_wrap">
                <button>Update</button>
            </div>
        </form>
    </div>
</div>