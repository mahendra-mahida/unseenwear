<?php
session_start();
if (isset($_SESSION['uname'])) {
?>

  <!DOCTYPE html>
  <html lang="en">

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <link rel="icon" type="image" href="dist\img\mainbazaar.png">
    <title>Sub Categorie</title>

    <!-- style here -->
    <?php
    include_once('includes/style.php');
    ?>
    <!-- DataTables -->
    <link rel="stylesheet" href="plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="plugins/datatables-buttons/css/buttons.bootstrap4.min.css">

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
                <h1 class="m-0">Sub Categories</h1>
              </div><!-- /.col -->
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                  <li class="breadcrumb-item"><a href="homepage.php">Home</a></li>
                  <li class="breadcrumb-item active">Sub Categorie</li>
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
              <div class="col-12">
                <div class="card">
                  <div class="card-header">Sub Category List</h3>
                    <a href="subcategorie-add.php"><button class="btn btn-primary float-right">ADD NEW</button></a>
                  </div>
                  <!-- /.card-header -->
                  <div class="card-body">
                    <table id="example1" class="table table-bordered table-striped">
                      <thead>
                        <tr>
                          <th>ID</th>
                          <th>Images</th>
                          <th>Categorie Name</th>
                          <th>Sub Categorie Name</th>
                          <th>Sub Categorie Desc</th>
                          <th>Action</th>
                        </tr>
                      </thead>
                      <tbody>

                        <!-- Categorie select query -->
                        <?php
                        include_once('includes/config.php');
                        $qry = "select * from subcategories order by id";
                        $result = mysqli_query($conn, $qry) or exit("Sub Categories select fail" . mysqli_error($conn));
                        while ($row = mysqli_fetch_array($result)) {

                        $catqry = "select catname from categories where id='".$row['catid']."'";
                        $catresult = mysqli_query($conn,$catqry) or exit("Categories select fail" . mysqli_error($conn));
                        $catrow = mysqli_fetch_array($catresult);
                        ?>
                          <tr>
                            <td> <?php echo $row['id']; ?> </td>
                            <td> <img src="../images/subcategories/<?php echo $row['image']; ?>" alt="m" width="200px"> </td>
                            <td> <?php echo $catrow['catname']; ?> </td>
                            <td> <?php echo $row['subcatname']; ?> </td>
                            <td> <?php echo $row['subcatdesc']; ?> </td>
                            <td>
                              <a href="subcategorie-delete.php?id=<?php echo $row['id']; ?>"><i class="fas fa-trash"></i></a>
                              <a href="subcategorie-edit.php?id=<?php echo $row['id']; ?>"><i class="fas fa-edit"></i></a>
                            </td>
                          </tr>
                        <?php
                        }
                        ?>

                      </tbody>
                    </table>
                  </div>
                  <!-- /.card-body -->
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
      <!-- DataTables  & Plugins -->
      <script src="plugins/datatables/jquery.dataTables.min.js"></script>
      <script src="plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
      <script src="plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
      <script src="plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
      <script src="plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
      <script src="plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
      <script src="plugins/jszip/jszip.min.js"></script>
      <script src="plugins/pdfmake/pdfmake.min.js"></script>
      <script src="plugins/pdfmake/vfs_fonts.js"></script>
      <script src="plugins/datatables-buttons/js/buttons.html5.min.js"></script>
      <script src="plugins/datatables-buttons/js/buttons.print.min.js"></script>
      <script src="plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
      <script>
        $(function() {
          $("#example1").DataTable({
            "responsive": true,
            "lengthChange": false,
            "autoWidth": false,
            "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
          }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
          $('#example2').DataTable({
            "paging": true,
            "lengthChange": false,
            "searching": false,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true,
          });
        });
      </script>
  </body>

  </html>

<?php
} else {
  $_SESSION['error'] = "You are not authorize to access this page without login";
  header("location:index.php");
}
?>