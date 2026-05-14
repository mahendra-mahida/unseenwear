<!DOCTYPE html>
<html lang="en">
<!-- Basic -->

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- Mobile Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">

    <!-- Site Metas -->
    <title>Unseenwear - Categories</title>
    <meta name="keywords" content="">
    <meta name="description" content="">
    <meta name="author" content="">

    <!-- Site Icons -->
    <link rel="shortcut icon" href="includes/images/lg.png" type="image/x-icon">
    <link rel="apple-touch-icon" href="images/apple-touch-icon.png">
    <?php include_once('includes/style.php'); ?>
</head>

<body>

    <!-- Start Main Top -->
    <?php include_once('includes/header.php'); ?>
    <!-- End Main Top -->

    <!-- Start Categories -->
    <div class="categories-shop bw-page bw-subcat-page">
        <div class="container">
            <div class="bw-page-header">
                <h1 class="bw-page-title">Sub Categories</h1>
                <p class="bw-page-subtitle">Choose a category and discover products designed for your style.</p>
            </div>
            <div class="row special-list">
                <?php
                include_once("includes/config.php");
                $catid = isset($_REQUEST['id']) ? (int)$_REQUEST['id'] : 0;

                if ($catid > 0) {
                    $subcatqry = "SELECT * FROM subcategories WHERE catid='" . $catid . "' ORDER BY id";
                } else {
                    $subcatqry = "SELECT * FROM subcategories ORDER BY id DESC";
                }

                $subcatresult = mysqli_query($conn, $subcatqry) or exit("Categories select fail " . mysqli_error($conn));

                if (mysqli_num_rows($subcatresult) === 0) {
                    echo "<div class='col-12'><div class='bw-panel p-4 text-center'>No sub categories found.</div></div>";
                }

                while ($subcatrow = mysqli_fetch_array($subcatresult)) {
                    $linkCatId = $catid > 0 ? $catid : (int)$subcatrow['catid'];
                ?>
                    <div class="col-lg-3 col-md-6 special-grid">
                        <div class="category-card bw-category-card h-100">
                            <div class="category-img">
                                <a href="viewproduct.php?catid=<?php echo $linkCatId; ?>&subcatid=<?php echo $subcatrow['id']; ?>">
                                    <img src="images/subcategories/<?php echo $subcatrow['image']; ?>" alt="Sub Category">
                                </a>
                            </div>
                            <div class="category-body">
                                <h4 class="category-title"><?php echo $subcatrow['subcatname']; ?></h4>
                                <a class="category-btn" href="viewproduct.php?catid=<?php echo $linkCatId; ?>&subcatid=<?php echo $subcatrow['id']; ?>">Explore Products</a>
                            </div>
                        </div>
                    </div>
                <?php
                }
                ?>
            </div>
        </div>
    </div>
    <!-- End Categories -->

    <!-- Start Footer -->
    <?php include_once('includes/footer.php'); ?>
    <!-- End Footer -->

    <!-- ALL JS FILES -->
    <?php include_once('includes/script.php'); ?>
    <script src="js/slider.js"></script>
</body>

</html>