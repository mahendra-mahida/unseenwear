<?php
session_start();
if(isset($_SESSION['uname'])){

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>Mainbazaar > Categorie Edit</title>

  <!-- style here -->
 <?php
 include_once('includes/style.php');
 ?>

</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Preloader -->
  <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="dist/img/mainbazaar.png" alt="mainbazaar" height="60" width="60">
  </div>

  <!-- Navbar -->
    <!-- navbar here -->
 <?php
 include_once('includes/header.php');
 ?>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <!-- sidebar here -->
 <?php
 include_once('includes/sidebar.php');
 ?>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
   <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Categories</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="homepage.php">Home</a></li>
              <li class="breadcrumb-item"><a href="categorie.php">Categorie</a></li>
              <li class="breadcrumb-item active">Category Edit</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <div class="row">
          <div class="col-md-12">
             <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">CATEGORY EDIT</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
               <?php
                    include_once('includes/config.php');
                    $id=$_REQUEST['id'];
                    $qry="select * from categories where id=$id";
                    $result=mysqli_query($conn, $qry) or exit("Categories select fail".mysqli_error($conn));
                    $row = mysqli_fetch_array($result);
                ?>
              <form action="categorie-update-db.php" method="post" enctype="multipart/form-data">
                <div class="card-body">
                  <div class="form-group">
                    <label for="exampleInputEmail1">Categorie Name</label>
                    <input type="text" class="form-control" id="catname" placeholder="Enter" name="catname" value="<?php echo $row['catname']?>">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                  </div>
                  <div class="form-group">
                    <label for="exampleInputPassword1">Categorie Description</label>
                    <textarea name="catdesc" id="catdesc" class="form-control"><?php echo $row['catdesc']?></textarea>
                  </div>
                  <div class="form-group">
                    <label for="exampleInputFile">Select image</label>
                    <div class="input-group">
                      <div class="custom-file">
                        <input type="file" class="custom-file-input" id="exampleInputFile" name="image">
                        <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                      </div>
                    </div>
                  </div>
                    <div class="form-group">
                    <label for="exampleInputPassword1">Old image</label>
                    <input type="hidden" name="oldimage" value="<?php echo $row['image']; ?>">
                    <img src="../images/categories/<?php echo $row['image']; ?>" alt="m" width="200px">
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
        <!-- /.row -->

      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <!-- footer here -->
 <?php
 include_once('includes/footer.php');
 ?>
<!-- ./wrapper -->

<!-- jQuery -->
<!-- script here -->
 <?php
 include_once('includes/script.php');
 ?>
</body>
</html>

<?php
}else{
  $_SESSION['error'] = "You are not authorize to access this page without login";
  header("location:index.php");
}
?>