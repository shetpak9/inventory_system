<div class="main">
    <div class="background_image">
    </div>
    <div class="container">
        <h2 class="header"><?= $h2 ?></h2><br>
        <form method="POST"action="insert">
            Product: <br>
            <input type="text" name="product" required><br><br>
            Quantity: <br>
            <input type="number" name="qty" required><br><br>
            Price: <br>
            <input type="number" step="0.1" name="price" required><br><br>
            <div class="btn_wrap">
                <input type="submit" name="submit" value="Submit">
            </div>    
        </form>
    </div>
<?php 
$success = $_GET['success'] ?? '';
if($success == 1):?>
    <div class="fade_mess">
        Product Added 
    </div>
<?php endif?>
</div>
<script>
  if (window.location.search) {
    const cleanUrl = window.location.origin + window.location.pathname;
    window.history.replaceState({}, document.title, cleanUrl);
  }
</script>
