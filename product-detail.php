<?php
session_start();
include("includes/config.php");

$product_id = intval($_GET['id']);

// Fetch product with category and subcategory details
$qry = "SELECT p.*, c.catname AS categoryname, s.subcatname AS subcategoryname
        FROM products p
        LEFT JOIN categories c ON p.catid = c.id
        LEFT JOIN subcategories s ON p.subcatid = s.id
        WHERE p.id = '$product_id'";

$result = mysqli_query($conn, $qry) or die("Product query failed: " . mysqli_error($conn));
$product = mysqli_fetch_assoc($result);

function limit_words($text, $limit = 4)
{
    $text = trim((string)$text);
    if ($text === '') {
        return '';
    }

    $words = preg_split('/\s+/', $text);
    if (count($words) <= $limit) {
        return $text;
    }

    return implode(' ', array_slice($words, 0, $limit)) . '...';
}

if (!$product) {
    echo "<h2 class='text-center text-danger'>Product not found!</h2>";
    exit;
}

// Fetch related products (same category, excluding current product)
$related_qry = "SELECT * FROM products WHERE catid = '" . $product['catid'] . "' AND id != '" . $product['id'] . "' LIMIT 10";
$related_result = mysqli_query($conn, $related_qry);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Unseenwear | Product Detail</title>
    <link rel="shortcut icon" href="includes/images/lg.png" type="image/x-icon">
    <?php include_once('includes/style.php'); ?>
</head>

<body>
    <!-- Header -->
    <?php include_once('includes/header.php'); ?>

    <!-- Product Detail Section -->
    <section class="bw-page bw-product-page">
        <div class="product-detail-shell">
            <div class="bw-page-header product-page-header">
                <p class="page-eyebrow">Product Detail</p>
                <h1 class="bw-page-title"><?php echo htmlspecialchars($product['productname']); ?></h1>
                <p class="bw-page-subtitle">Clean essentials, elevated details, and a layout that keeps the product first.</p>
            </div>

            <div class="product-detail-hero">
                <div class="product-detail-media bw-panel">
                    <button class="wishlist-btn wishlist-toggle" type="button" aria-label="Add to wishlist"
                        data-id="<?php echo (int)$product['id']; ?>"
                        data-name="<?php echo htmlspecialchars($product['productname'], ENT_QUOTES, 'UTF-8'); ?>"
                        data-price="<?php echo htmlspecialchars($product['productprice'], ENT_QUOTES, 'UTF-8'); ?>"
                        data-image="images/products/<?php echo htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8'); ?>"
                        data-url="product-detail.php?id=<?php echo (int)$product['id']; ?>">
                        <i class="fa-regular fa-heart"></i>
                    </button>
                    <img src="images/products/<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['productname']); ?>" loading="eager" decoding="async">
                </div>

                <div class="product-detail-summary bw-panel">
                    <div class="product-flag">In focus</div>
                    <p class="product-kicker"><?php echo htmlspecialchars($product['categoryname']); ?> / <?php echo htmlspecialchars($product['subcategoryname']); ?></p>
                    <div class="price-tag">₹<?php echo number_format($product['productprice'], 2); ?>/-</div>
                    <p class="product-desc product-desc-lead"><?php echo nl2br(htmlspecialchars($product['productdesc'])); ?></p>

                    <div class="product-attribute-grid">
                        <div class="product-attribute">
                            <span>Category</span>
                            <strong><?php echo htmlspecialchars($product['categoryname']); ?></strong>
                        </div>
                        <div class="product-attribute">
                            <span>Subcategory</span>
                            <strong><?php echo htmlspecialchars($product['subcategoryname']); ?></strong>
                        </div>
                        <div class="product-attribute">
                            <span>Style</span>
                            <strong>Clean silhouette</strong>
                        </div>
                    </div>

                    <p class="choice-label">Choose Color</p>
                    <div class="color-group" role="group" aria-label="Choose product color">
                        <button class="color-chip color-sage active" type="button" aria-label="Sage color"></button>
                        <button class="color-chip color-rose" type="button" aria-label="Rose color"></button>
                        <button class="color-chip color-silver" type="button" aria-label="Silver color"></button>
                        <button class="color-chip color-beige" type="button" aria-label="Beige color"></button>
                    </div>

                    <p class="choice-label">Select Size</p>
                    <div class="size-group" role="group" aria-label="Choose product size">
                        <button class="size-chip active" type="button">XS</button>
                        <button class="size-chip" type="button">S</button>
                        <button class="size-chip" type="button">M</button>
                        <button class="size-chip" type="button">L</button>
                        <button class="size-chip" type="button">XL</button>
                    </div>

                    <div class="product-action-row">
                        <a href="javascript:void(0);" class="bw-btn bw-btn-primary addToCart add-cart-wide" data-id="<?php echo $product['id']; ?>">
                            <i class="fa fa-shopping-cart"></i> Add to Cart
                        </a>
                        <a href="viewproduct.php" class="bw-btn bw-btn-secondary add-cart-wide">Back to Products</a>
                    </div>

                    <div class="product-support-note">
                        <i class="fa-solid fa-shield-heart"></i>
                        <span>Secure checkout, clean delivery flow, and quick wishlist save.</span>
                    </div>
                </div>
            </div>

            <div class="product-detail-grid">
                <article class="bw-panel product-story-card">
                    <p class="section-eyebrow">Product Notes</p>
                    <h2>Built for everyday wear</h2>
                    <p>The layout now gives the product room to breathe, keeping the image large and the purchase path simple.</p>
                    <ul class="product-story-list">
                        <li>Large image presentation for stronger visual focus.</li>
                        <li>Refined meta, sizing, and action blocks.</li>
                        <li>Comfortable spacing with stronger hierarchy.</li>
                    </ul>
                </article>

                <article class="bw-panel product-story-card product-story-card-soft">
                    <p class="section-eyebrow">Why It Works</p>
                    <h2>Clear details, less clutter</h2>
                    <p>The previous boxed container has been removed so the detail page feels more open and premium.</p>
                    <div class="product-story-pills">
                        <span>Open layout</span>
                        <span>Strong visuals</span>
                        <span>Simple actions</span>
                    </div>
                </article>
            </div>

            <div class="product-related-section">
                <div class="section-header-inline">
                    <div>
                        <p class="section-eyebrow">Related Products</p>
                        <h2 class="section-title-inline">Keep browsing similar picks</h2>
                    </div>
                </div>

                <?php if (mysqli_num_rows($related_result) > 0) { ?>
                    <div class="related-products product-detail-related-swiper">
                        <?php while ($rel = mysqli_fetch_assoc($related_result)) { ?>
                            <div class="products-single bw-product-card">
                                <div class="box-img">
                                    <button class="wishlist-btn wishlist-toggle" type="button" aria-label="Add to wishlist"
                                        data-id="<?php echo (int)$rel['id']; ?>"
                                        data-name="<?php echo htmlspecialchars($rel['productname'], ENT_QUOTES, 'UTF-8'); ?>"
                                        data-price="<?php echo htmlspecialchars($rel['productprice'], ENT_QUOTES, 'UTF-8'); ?>"
                                        data-image="images/products/<?php echo htmlspecialchars($rel['image'], ENT_QUOTES, 'UTF-8'); ?>"
                                        data-url="product-detail.php?id=<?php echo (int)$rel['id']; ?>">
                                        <i class="fa-regular fa-heart"></i>
                                    </button>
                                    <a href="product-detail.php?id=<?php echo $rel['id']; ?>">
                                        <img src="images/products/<?php echo htmlspecialchars($rel['image']); ?>" alt="<?php echo htmlspecialchars($rel['productname']); ?>" loading="lazy" decoding="async">
                                    </a>
                                </div>
                                <div class="why-text bw-product-content">
                                    <h6 class="product-title"><?php echo htmlspecialchars(limit_words($rel['productname'], 4), ENT_QUOTES, 'UTF-8'); ?></h6>
                                    <p class="price">₹<?php echo number_format($rel['productprice'], 2); ?>/-</p>
                                    <a class="cart-btn" href="product-detail.php?id=<?php echo $rel['id']; ?>">View Product</a>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                <?php } else { ?>
                    <p class="text-muted">No related products found.</p>
                <?php } ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include_once('includes/footer.php'); ?>
    <?php include_once('includes/script.php'); ?>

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