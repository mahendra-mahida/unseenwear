<?php
session_start();
if(isset($_SESSION['uname'])){
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>Mainbazaar > Product Edit</title>

  <!-- style here -->
  <?php include_once('includes/style.php'); ?>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Preloader -->
  <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="dist/img/mainbazaar.png" alt="mainbazaar" height="60" width="60">
  </div>

  <!-- Navbar -->
  <?php include_once('includes/header.php'); ?>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <?php include_once('includes/sidebar.php'); ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
   <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Products</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="homepage.php">Home</a></li>
              <li class="breadcrumb-item"><a href="product.php">Products</a></li>
              <li class="breadcrumb-item active">Product Edit</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">
             <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">PRODUCT EDIT</h3>
              </div>
              <!-- /.card-header -->

              <?php
                include_once('includes/config.php');
                $id = $_REQUEST['id'];
                $qry = "SELECT * FROM products WHERE id=$id";
                $result = mysqli_query($conn, $qry) or exit("Product select fail: ".mysqli_error($conn));
                $row = mysqli_fetch_array($result);
              ?>

              <form action="products-update-db.php" method="post" enctype="multipart/form-data">
                <div class="card-body">

                  <div class="form-group">
                    <label>Product Name</label>
                    <input type="text" class="form-control" name="productname" value="<?php echo $row['productname']; ?>">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                  </div>

                  <div class="form-group">
                    <label>Product Description</label>
                    <textarea name="productdesc" class="form-control"><?php echo $row['productdesc']; ?></textarea>
                  </div>

                  <div class="form-group">
                    <label>Product Price</label>
                    <input type="number" class="form-control" name="productprice" value="<?php echo $row['productprice']; ?>">
                  </div>

                  <div class="form-group">
                    <label>Category</label>
                    <select name="catid" class="form-control">
                      <?php
                        $catqry = "SELECT * FROM categories";
                        $catres = mysqli_query($conn, $catqry);
                        while($cat = mysqli_fetch_array($catres)){
                          $selected = ($cat['id'] == $row['catid']) ? "selected" : "";
                          echo "<option value='".$cat['id']."' $selected>".$cat['catname']."</option>";
                        }
                      ?>
                    </select>
                  </div>

                  <div class="form-group">
                    <label>Subcategory</label>
                    <select name="subcatid" class="form-control">
                      <?php
                        $subqry = "SELECT * FROM subcategories";
                        $subres = mysqli_query($conn, $subqry);
                        while($sub = mysqli_fetch_array($subres)){
                          $selected = ($sub['id'] == $row['subcatid']) ? "selected" : "";
                          echo "<option value='".$sub['id']."' $selected>".$sub['subcatname']."</option>";
                        }
                      ?>
                    </select>
                  </div>

                  <div class="form-group">
                    <label>Select Image</label>
                    <div class="input-group">
                      <div class="custom-file">
                        <input type="file" class="custom-file-input" name="image">
                        <label class="custom-file-label">Choose file</label>
                      </div>
                    </div>
                  </div>

                  <div class="form-group">
                    <label>Old Image</label>
                    <input type="hidden" name="oldimage" value="<?php echo $row['image']; ?>">
                    <img src="../images/products/<?php echo $row['image']; ?>" width="200px">
                  </div>

                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">UPDATE</button>
                </div>
              </form>

            </div>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <?php include_once('includes/footer.php'); ?>
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<?php include_once('includes/script.php'); ?>
</body>
</html>

<?php
}else{
  $_SESSION['error'] = "You are not authorize to access this page without login";
  header("location:index.php");
}
?>
