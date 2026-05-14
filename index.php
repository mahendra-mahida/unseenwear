<?php
if (!function_exists('bw_limit_words')) {
    function bw_limit_words($text, $limit = 7)
    {
        $text = trim((string)$text);
        if ($text === '') {
            return '';
        }

        $words = preg_split('/\s+/', $text);
        if (!$words || count($words) <= $limit) {
            return $text;
        }

        return implode(' ', array_slice($words, 0, $limit)) . '...';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<!-- Basic -->

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- Mobile Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">

    <!-- Site Metas -->
    <title>Unseenwear</title>
    <meta name="keywords" content="">
    <meta name="description" content="">
    <meta name="author" content="">

    <!-- Site Icons -->
    <link rel="shortcut icon" href="includes/images/lg.png" type="image/x-icon">
    <?php
    include_once('includes/style.php');
    ?>

</head>

<body class="bw-home">

    <!-- Start Main Top -->
    <?php
    include_once('includes/header.php');
    ?>

    <!-- Image Slider -->
    <div class="slider-container">
        <div class="slider-wrapper">
            <div class="slider" id="slider">
                <?php
                include_once("admin/includes/config.php");
                $res = mysqli_query($conn, "SELECT * FROM homepage_slider ORDER BY id DESC LIMIT 5");
                while ($row = mysqli_fetch_assoc($res)) {
                    echo "<div class='slide '>
                                                <img src='images/sliders/{$row['image']}' alt='Slider' loading='lazy' decoding='async'>
                      </div>";
                }
                ?>
            </div>
        </div>
    </div>

    <div class="container bw-pill-wrap">
        <div class="category-pills" aria-label="Shop by category">
            <a href="viewproduct.php" class="category-pill active">All</a>
            <?php
            $pillResult = mysqli_query($conn, "SELECT id, catname FROM categories ORDER BY id DESC LIMIT 10");
            if ($pillResult) {
                while ($pill = mysqli_fetch_assoc($pillResult)) {
            ?>
                    <a href="viewproduct.php?catid=<?php echo (int)$pill['id']; ?>" class="category-pill"><?php echo htmlspecialchars($pill['catname']); ?></a>
            <?php
                }
            }
            ?>
        </div>
    </div>

    <!-- Mobile Brand Logos -->
    <div class="curve-container curve-container-1">
        <div class="container">
            <div class="category-header">
                <h2 class="category-title">Choose Brands Wear</h2>
                <a href="viewproduct.php" class="see-all-link">See All</a>
            </div>
            <div class="mobile-brands">
                <div class="brand-item">
                    <img src="includes/images/brands/nike.png" alt="Nike" loading="lazy" decoding="async">
                    <span>Nike</span>
                </div>
                <div class="brand-item">
                    <img src="includes/images/brands/puma.png" alt="Puma" loading="lazy" decoding="async">
                    <span>Puma</span>
                </div>
                <div class="brand-item">
                    <img src="includes/images/brands/adidas.png" alt="Adidas" loading="lazy" decoding="async">
                    <span>Adidas</span>
                </div>
                <div class="brand-item">
                    <img src="includes/images/brands/reebok.png" alt="Reebok" loading="lazy" decoding="async">
                    <span>Reebok</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Start Categories  -->
    <div class="curve-container bw-home-category-wrap">
        <div class="container">
            <div class="category-header">
                <h2 class="category-title">Top Categories</h2>
                <a href="viewproduct.php" class="see-all-link">See All</a>
            </div>

            <?php
            $homeCategories = [];
            $homecatqry = "SELECT id, catname, image FROM categories WHERE is_featured = 1 ORDER BY id";
            $homecatresult = mysqli_query($conn, $homecatqry);
            if ($homecatresult) {
                while ($homecatrow = mysqli_fetch_assoc($homecatresult)) {
                    $homeCategories[] = $homecatrow;
                }
            }

            if (count($homeCategories) === 0) {
                $fallbackResult = mysqli_query($conn, "SELECT id, catname, image FROM categories ORDER BY id DESC LIMIT 10");
                if ($fallbackResult) {
                    while ($fallbackRow = mysqli_fetch_assoc($fallbackResult)) {
                        $homeCategories[] = $fallbackRow;
                    }
                }
            }
            ?>

            <?php if (!empty($homeCategories)) { ?>
                <section class="bw-home-category-showcase" aria-label="Auto sliding top categories">
                    <div class="bw-home-category-copy">
                        <h3>Featuring Top Categories</h3>
                        <p>Shop top categories.</p>
                    </div>

                    <div class="bw-home-category-swiper">
                        <div class="bw-home-category-track">
                            <?php
                            for ($loop = 0; $loop < 2; $loop++) {
                                foreach ($homeCategories as $catItem) {
                            ?>
                                    <a class="bw-home-category-item" href="viewsubcatgories.php?id=<?php echo (int)$catItem['id']; ?>">
                                        <span class="bw-home-category-thumb">
                                            <img src="images/categories/<?php echo htmlspecialchars($catItem['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($catItem['catname'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" decoding="async">
                                        </span>
                                        <span class="bw-home-category-name"><?php echo htmlspecialchars($catItem['catname'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    </a>
                            <?php
                                }
                            }
                            ?>
                        </div>
                    </div>
                </section>
            <?php } ?>
        </div>
    </div>
    <!-- End Categories -->

    <!-- Start Products  -->
    <div class="curve-container">
        <div class="container">
            <div class="category-header">
                <h2 class="category-title">Featured Products</h2>
                <a href="viewproduct.php" class="see-all-link">See All</a>
            </div>

            <div class="row special-list">
                <?php
                // Check if catid and subcatid are passed, otherwise show only 4 products
                $catid = isset($_REQUEST['catid']) ? $_REQUEST['catid'] : "";
                $subcatid = isset($_REQUEST['subcatid']) ? $_REQUEST['subcatid'] : "";

                if ($catid != "" && $subcatid != "") {
                    $productscatqry = "SELECT * FROM products WHERE is_featured = 1 LIMIT 4";
                } else {
                    $productscatqry = "SELECT * FROM products WHERE is_featured = 1 LIMIT 4"; // Show only 4 products by default
                }

                $productscatresult = mysqli_query($conn, $productscatqry) or exit("Products select fail: " . mysqli_error($conn));
                while ($productsrow = mysqli_fetch_array($productscatresult)) {
                ?>
                    <div class="col-lg-3 col-md-6 special-grid best-seller">
                        <div class="products-single bw-product-card">
                            <div class="box-img">
                                <button class="wishlist-btn wishlist-toggle" type="button" aria-label="Add to wishlist"
                                    data-id="<?php echo (int)$productsrow['id']; ?>"
                                    data-name="<?php echo htmlspecialchars($productsrow['productname'], ENT_QUOTES, 'UTF-8'); ?>"
                                    data-price="<?php echo htmlspecialchars($productsrow['productprice'], ENT_QUOTES, 'UTF-8'); ?>"
                                    data-image="images/products/<?php echo htmlspecialchars($productsrow['image'], ENT_QUOTES, 'UTF-8'); ?>"
                                    data-url="product-detail.php?id=<?php echo (int)$productsrow['id']; ?>">
                                    <i class="fa-regular fa-heart"></i>
                                </button>
                                <a href="product-detail.php?id=<?php echo $productsrow['id']; ?>">
                                    <img src="images/products/<?php echo $productsrow['image']; ?>" class="img-fluid" alt="NOT FOUND" loading="lazy" decoding="async">
                                </a>
                            </div>
                            <div class="why-text bw-product-content">
                                <h4 class="product-title"><?php echo htmlspecialchars(bw_limit_words($productsrow['productname'], 7), ENT_QUOTES, 'UTF-8'); ?></h4>
                                <h5 class="price">₹<?php echo $productsrow['productprice']; ?>/-</h5>
                                <a class="cart-btn addToCart" href="javascript:void(0);" data-id="<?php echo $productsrow['id']; ?>">
                                    Add to Cart
                                </a>
                            </div>
                        </div>
                    </div>
                <?php
                }
                ?>
            </div>

        </div>
    </div>
    <!-- End Products  -->

    <!-- Start Deal Section -->
    <div class="curve-container">
        <div class="container">
            <div class="deal-section">
                <div class="deal-images">
                    <?php
                    $dealImages = [];
                    $dealResult = mysqli_query($conn, "SELECT image FROM products WHERE is_featured = 1 ORDER BY id DESC LIMIT 2");
                    if ($dealResult) {
                        while ($dealRow = mysqli_fetch_assoc($dealResult)) {
                            $dealImages[] = $dealRow['image'];
                        }
                    }

                    $dealImg1 = isset($dealImages[0]) ? "images/products/" . $dealImages[0] : "includes/images/lg.png";
                    $dealImg2 = isset($dealImages[1]) ? "images/products/" . $dealImages[1] : "includes/images/lg.png";
                    ?>
                    <img src="<?php echo $dealImg1; ?>" alt="Deal Product 1" class="img-1" loading="lazy" decoding="async">
                    <img src="<?php echo $dealImg2; ?>" alt="Deal Product 2" class="img-2" loading="lazy" decoding="async">
                </div>

                <div class="deal-content">
                    <h6 class="deal-label">Limited Time Offer</h6>
                    <p class="discount">Flat 35% OFF on selected styles</p>
                    <h2 class="deal-title">Weekend Fashion Deal</h2>
                    <p class="deal-desc">Grab your favorite streetwear picks before the timer ends. Extra savings are applied at checkout on eligible products.</p>

                    <div class="countdown">
                        <span id="days">00</span>d :
                        <span id="hours">00</span>h :
                        <span id="minutes">00</span>m :
                        <span id="seconds">00</span>s
                    </div>

                    <a href="viewproduct.php" class="deal-button">Shop The Deal</a>
                </div>
            </div>
        </div>
    </div>
    <!-- End Deal Section -->

    <!-- Start Footer  -->
    <?php
    include_once('includes/footer.php');
    ?>
    <!-- End copyright  -->

    <!-- ALL JS FILES -->
    <?php
    include_once('includes/script.php');
    ?>

    <script src="js/slider.js"></script>
    <script src="js/countdown.js"></script>
    <script>
        $(document).ready(function() {
            $(document).on("click", ".addToCart", function(e) {
                e.preventDefault();
                var $btn = $(this);
                if ($btn.data('busy')) {
                    return;
                }
                var product_id = $(this).data('id');
                var defaultText = $btn.data('default-text') || $.trim($btn.text()) || 'Add to Cart';

                $btn.data('busy', true);
                $btn.data('default-text', defaultText);

                $.ajax({
                    url: "addtocart.php",
                    type: "GET",
                    data: {
                        id: product_id
                    },
                    success: function(result) {
                        if (result.trim() === "login_required") {
                            window.location.href = "login.php";
                        } else if (result.trim() === "success") {
                            $btn.html('<i class="fa-solid fa-check"></i> Added');
                            $btn.addClass('is-added-success');

                            window.setTimeout(function() {
                                $btn.text(defaultText);
                                $btn.removeClass('is-added-success');
                            }, 1600);
                        } else {
                            alert("Something went wrong: " + result);
                        }
                    },
                    error: function() {
                        alert("Server error! Please try again.");
                    },
                    complete: function() {
                        $btn.data('busy', false);
                    }
                });
            });
        });
    </script>

</body>

</html>