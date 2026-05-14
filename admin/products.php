<?php
session_start();
if (isset($_SESSION['uname'])) {
  include_once('includes/config.php');
?>

  <!DOCTYPE html>
  <html lang="en">

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <link rel="icon" type="image" href="dist/img/mainbazaar.png">
    <title>Products</title>

    <?php include_once('includes/style.php'); ?>
  </head>

  <body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">
      <?php include_once('includes/header.php'); ?>
      <?php include_once('includes/sidebar.php'); ?>

      <div class="content-wrapper">
        <div class="content-header">
          <div class="container-fluid">
            <div class="row mb-2">
              <div class="col-sm-6">
                <h1 class="m-0">Products</h1>
              </div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                  <li class="breadcrumb-item"><a href="homepage.php">Home</a></li>
                  <li class="breadcrumb-item active">Products</li>
                </ol>
              </div>
            </div>
          </div>
        </div>

        <section class="content">
          <div class="container-fluid">
            <?php

            // Fetch total number of products
            $total_qry = "SELECT COUNT(*) as total_products FROM products";
            $total_result = mysqli_query($conn, $total_qry);
            $total_row = mysqli_fetch_assoc($total_result);
            $total_products = $total_row['total_products'];
            ?>

            <div class="mb-3 justify-content-between align-items-center">
              <a href="products-add.php" class="btn btn-primary">Add New Product +</a>
              <span class="btn btn-primary">
                Total Products: <?php echo $total_products; ?>
              </span>
            </div>

            <div class="row">
              <?php
              include_once('includes/config.php');
              $qry = "SELECT * FROM products ORDER BY id DESC";
              $result = mysqli_query($conn, $qry) or exit("Product select fail" . mysqli_error($conn));

              while ($row = mysqli_fetch_array($result)) {
                $catqry = "SELECT catname FROM categories WHERE id='" . $row['catid'] . "'";
                $catresult = mysqli_query($conn, $catqry);
                $catrow = mysqli_fetch_array($catresult);

                $subcatqry = "SELECT subcatname FROM subcategories WHERE id='" . $row['subcatid'] . "'";
                $subcatresult = mysqli_query($conn, $subcatqry);
                $subcatrow = mysqli_fetch_array($subcatresult);
              ?>
                <div class="col-md-3 col-sm-6">
                  <div class="product-card">
                    <img src="../images/products/<?php echo $row['image']; ?>" class="product-image" alt="Product">
                    <?php
                    // Limit product title to 30 characters
                    $product_name = strlen($row['productname']) > 30 ? substr($row['productname'], 0, 30) . "..." : $row['productname'];
                    ?>
                    <div class="product-title"><?php echo htmlspecialchars($product_name); ?></div>
                    <div class="product-price">₹<?php echo number_format($row['productprice'], 2); ?></div>
                    <div class="mt-3 d-flex justify-content-between">
                      <a href="products-edit.php?id=<?php echo $row['id']; ?>" class="btn btn-product btn-edit">Edit</a>
                      <a href="products-delete.php?id=<?php echo $row['id']; ?>" class="btn btn-product btn-delete">Delete</a>
                    </div>
                  </div>
                </div>
              <?php
              }
              ?>
            </div>
          </div>
        </section>
      </div>

      <?php include_once('includes/footer.php'); ?>
      <?php include_once('includes/script.php'); ?>
    </div>
  </body>

  </html>

<?php
} else {
  $_SESSION['error'] = "You are not authorized to access this page without login";
  header("location:index.php");
}
?>