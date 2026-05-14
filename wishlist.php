<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Unseenwear - Wishlist</title>
    <link rel="shortcut icon" href="includes/images/lg.png" type="image/x-icon">
    <?php include_once('includes/style.php'); ?>
</head>

<body>
    <?php include_once('includes/header.php'); ?>

    <section class="bw-page bw-wishlist-page">
        <div class="container">
            <div class="bw-page-header">
                <h1 class="bw-page-title">My Wishlist</h1>
                <p class="bw-page-subtitle">Products you saved for later.</p>
            </div>

            <div id="wishlist-empty" class="bw-panel wishlist-empty" hidden>
                <i class="fa-regular fa-heart"></i>
                <h2>No items yet</h2>
                <p>Tap the heart icon on products to save them here.</p>
                <a href="viewproduct.php" class="bw-btn bw-btn-primary">Explore Products</a>
            </div>

            <div id="wishlist-grid" class="wishlist-grid"></div>
        </div>
    </section>

    <?php include_once('includes/footer.php'); ?>
    <?php include_once('includes/script.php'); ?>
</body>

</html>
