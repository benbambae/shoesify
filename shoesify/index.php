<!DOCTYPE html>
<?php
include 'include/header.php';
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shoesify - Premium Footwear</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">

</head>
<body>
    <div class="hero">
        <div class="hero-content">
            <h1>Step into Luxury</h1>
            <p>Discover our premium collection of handcrafted footwear</p>
        </div>
    </div>

    <div class="categories">
        <div class="category" onclick="window.location.href='product_listing.php?gender=Men'">
            <img src="assets/img/men/zmen.png" alt="Men's Collection">
            <div class="category-content">
                <h2>Men's Collection</h2>
                <p>Elegant and sophisticated footwear for the modern gentleman</p>
                <a href="product_listing.php?gender=Men" class="shop-now">Shop Men's</a>
            </div>
        </div>
        
        <div class="category" onclick="window.location.href='product_listing.php?gender=Women'">
            <img src="assets/img/female/women.png" alt="Women's Collection">
            <div class="category-content">
                <h2>Women's Collection</h2>
                <p>Stylish and comfortable shoes for the contemporary woman</p>
                <a href="product_listing.php?gender=Women" class="shop-now">Shop Women's</a>
            </div>
        </div>
    </div>
</body>
</html>
<footer>
<?php
include 'include/footer.php';
?>
</footer>