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
    <title>Unseenwear - Products</title>
    <meta name="keywords" content="">
    <meta name="description" content="">
    <meta name="author" content="">

    <!-- Site Icons -->
    <link rel="shortcut icon" href="includes/images/lg.png" type="image/x-icon">
    <link rel="apple-touch-icon" href="images/apple-touch-icon.png">
    <?php
    include_once('includes/style.php');
    ?>
</head>

<body>
    <!-- Start Main Top -->
    <?php
    include_once('includes/header.php');
    ?>
    <!-- End Main Top -->

    <!-- Start Products  -->
    <div class="categories-shop bw-page">
        <div class="container">
            <div class="bw-page-header">
                <h1 class="bw-page-title">Products</h1>
                <p class="bw-page-subtitle">Explore premium picks curated for your everyday style.</p>
            </div>

            <div class="row special-list">
                <?php
                include_once("includes/config.php");

                $catid = isset($_REQUEST['catid']) ? (int)$_REQUEST['catid'] : 0;
                $subcatid = isset($_REQUEST['subcatid']) ? (int)$_REQUEST['subcatid'] : 0;

                if ($catid > 0 && $subcatid > 0) {
                    $productscatqry = "SELECT * FROM products WHERE catid='" . $catid . "' AND subcatid='" . $subcatid . "' ORDER BY id";
                } elseif ($catid > 0) {
                    $productscatqry = "SELECT * FROM products WHERE catid='" . $catid . "' ORDER BY id";
                } else {
                    $productscatqry = "SELECT * FROM products ORDER BY id DESC";
                }

                $productscatresult = mysqli_query($conn, $productscatqry) or exit("Categories select fail: " . mysqli_error($conn));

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

    <!-- Start Footer  -->
    <?php
    include_once('includes/footer.php');
    ?>
    <!-- End Footer -->

    <!-- ALL JS FILES -->
    <?php
    include_once('includes/script.php');
    ?>
    <script src="js/slider.js"></script>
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