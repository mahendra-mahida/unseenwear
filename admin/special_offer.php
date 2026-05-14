<?php
session_start();
if (isset($_SESSION['uname'])) {
?>

  <!DOCTYPE html>
  <html lang="en">

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <link rel="icon" type="image" href="dist/img/mainbazaar.png">
    <title>Mainbazaar | Dashboard</title>

    <?php include_once('includes/style.php'); ?>

    <!-- DataTables -->
    <link rel="stylesheet" href="plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
  </head>

  <body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

      <!-- Navbar -->
      <?php include_once('includes/header.php'); ?>
      <!-- Sidebar -->
      <?php include_once('includes/sidebar.php'); ?>

      <div class="content-wrapper">

        <!-- Page Header -->
        <div class="content-header">
          <div class="container-fluid">
            <div class="row mb-2">
              <div class="col-sm-6">
                <h1 class="m-0">Special Offer Update</h1>
              </div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                  <li class="breadcrumb-item"><a href="homepage.php">Home</a></li>
                  <li class="breadcrumb-item active">Special Offer</li>
                </ol>
              </div>
            </div>
          </div>
        </div>

        <!-- Main Content -->
        <section class="content">
          <div class="container-fluid">

            <div class="row mt-4">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Manage Special Deal</h3>
                  </div>
                  <div class="card-body">
                    <?php
                    include_once('includes/config.php');

                    // Handle form submission
                    if (isset($_POST['update_deal'])) {
                      $title = mysqli_real_escape_string($conn, $_POST['title']);
                      $description = mysqli_real_escape_string($conn, $_POST['description']);
                      $discount = mysqli_real_escape_string($conn, $_POST['discount']);
                      $price = mysqli_real_escape_string($conn, $_POST['price']);

                      // Handle image1
                      $image1 = "";
                      if (!empty($_FILES['image1']['name'])) {
                        $image1 = time() . "_1_" . $_FILES['image1']['name'];
                        move_uploaded_file($_FILES['image1']['tmp_name'], "../images/deals/" . $image1);
                      }

                      // Handle image2
                      $image2 = "";
                      if (!empty($_FILES['image2']['name'])) {
                        $image2 = time() . "_2_" . $_FILES['image2']['name'];
                        move_uploaded_file($_FILES['image2']['tmp_name'], "../images/deals/" . $image2);
                      }

                      // Check record
                      $checkQry = "SELECT * FROM special_offer ORDER BY id DESC LIMIT 1";
                      $checkResult = mysqli_query($conn, $checkQry);

                      if (mysqli_num_rows($checkResult) > 0) {
                        $existing = mysqli_fetch_assoc($checkResult);
                        $id = $existing['id'];

                        $updateQry = "UPDATE special_offer SET
                                    title='$title',
                                    description='$description',
                                    discount='$discount',
                                    price='$price'";

                        if ($image1 != "") $updateQry .= ", image1='$image1'";
                        if ($image2 != "") $updateQry .= ", image2='$image2'";

                        $updateQry .= " WHERE id='$id'";
                        mysqli_query($conn, $updateQry);
                      } else {
                        $insertQry = "INSERT INTO special_offer (title, description, discount, price, image1, image2)
                                  VALUES ('$title','$description','$discount','$price','$image1','$image2')";
                        mysqli_query($conn, $insertQry);
                      }

                      echo "<div class='alert alert-success'>Special Offer updated successfully!</div>";
                    }

                    // Fetch latest deal
                    $dealQry = "SELECT * FROM special_offer ORDER BY id DESC LIMIT 1";
                    $dealResult = mysqli_query($conn, $dealQry);
                    $dealRow = mysqli_fetch_assoc($dealResult);
                    ?>

                    <form method="POST" enctype="multipart/form-data">
                      <div class="form-group">
                        <label>Deal Title</label>
                        <input type="text" name="title" class="form-control"
                          value="<?php echo $dealRow['title'] ?? ''; ?>" required>
                      </div>

                      <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" class="form-control" rows="3" required><?php echo $dealRow['description'] ?? ''; ?></textarea>
                      </div>

                      <div class="form-group">
                        <label>Discount (%)</label>
                        <input type="number" name="discount" class="form-control"
                          value="<?php echo $dealRow['discount'] ?? ''; ?>" required>
                      </div>

                      <div class="form-group">
                        <label>Price (₹)</label>
                        <input type="number" step="0.01" name="price" class="form-control"
                          value="<?php echo $dealRow['price'] ?? ''; ?>" required>
                      </div>

                      <!-- Image 1 -->
                      <div class="form-group">
                        <label>Deal Image 1</label>
                        <input type="file" name="image1" class="form-control-file">
                        <?php if (!empty($dealRow['image1'])) { ?>
                          <br>
                          <img src="../images/deals/<?php echo $dealRow['image1']; ?>" width="150px" class="mt-2">
                        <?php } ?>
                      </div>

                      <!-- Image 2 -->
                      <div class="form-group">
                        <label>Deal Image 2</label>
                        <input type="file" name="image2" class="form-control-file">
                        <?php if (!empty($dealRow['image2'])) { ?>
                          <br>
                          <img src="../images/deals/<?php echo $dealRow['image2']; ?>" width="150px" class="mt-2">
                        <?php } ?>
                      </div>

                      <button type="submit" name="update_deal" class="btn btn-primary">Update Deal</button>
                    </form>

                  </div>
                </div>
              </div>
            </div>

          </div>
        </section>

      </div>

      <?php include_once('includes/footer.php'); ?>
    </div>

    <?php include_once('includes/script.php'); ?>

  </body>

  </html>

<?php
} else {
  $_SESSION['error'] = "You are not authorized to access this page without login";
  header("location:index.php");
}
?>