<?php
session_start();
if (isset($_SESSION['uname'])) {
    include_once('includes/config.php');

    // Handle form submission
    if (isset($_POST['upload_slider'])) {
        if (!empty($_FILES['slider_images']['name'][0])) {
            $uploadDir = dirname(__DIR__) . "/images/sliders/";

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            foreach ($_FILES['slider_images']['tmp_name'] as $key => $tmpName) {
                $fileName = time() . "_" . $_FILES['slider_images']['name'][$key];
                move_uploaded_file($tmpName, $uploadDir . $fileName);

                // Insert into DB
                $insert = "INSERT INTO homepage_slider (image) VALUES ('$fileName')";
                mysqli_query($conn, $insert);
            }

            $msg = "Slider images uploaded successfully!";
        }
    }

    // Delete image
    if (isset($_GET['delete'])) {
        $id = $_GET['delete'];
        $res = mysqli_query($conn, "SELECT image FROM homepage_slider WHERE id=$id");
        $row = mysqli_fetch_assoc($res);
        $filePath = dirname(__DIR__) . "/images/sliders/" . $row['image'];

        if (file_exists($filePath)) {
            unlink($filePath);
        }

        mysqli_query($conn, "DELETE FROM homepage_slider WHERE id=$id");
        header("Location: manage_slider.php");
        exit;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Slider | Admin</title>
  <?php include_once('includes/style.php'); ?>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <?php include_once('includes/header.php'); ?>
  <?php include_once('includes/sidebar.php'); ?>

  <div class="content-wrapper">
    <div class="content-header">
      <h1 class="m-0">Manage Homepage Slider</h1>
    </div>

    <section class="content">
      <div class="container-fluid">

        <?php if (!empty($msg)) echo "<div class='alert alert-success'>$msg</div>"; ?>

        <div class="card">
          <div class="card-header">Upload Slider Images</div>
          <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
              <div class="form-group">
                <label>Select Images</label>
                <input type="file" name="slider_images[]" multiple required>
              </div>
              <button type="submit" name="upload_slider" class="btn btn-primary">Upload</button>
            </form>
          </div>
        </div>

        <div class="card mt-3">
          <div class="card-header">Current Slider Images</div>
          <div class="card-body">
            <div class="row">
              <?php
              $res = mysqli_query($conn, "SELECT * FROM homepage_slider ORDER BY id DESC");
              while ($row = mysqli_fetch_assoc($res)) {
                  echo "
                  <div class='col-md-3 text-center'>
                    <img src='../images/sliders/{$row['image']}' width='100%' class='mb-2'>
                    <a href='?delete={$row['id']}' class='btn btn-danger btn-sm'>Delete</a>
                  </div>";
              }
              ?>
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
  header("location:index.php");
}
?>
