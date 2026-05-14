<?php
session_start();
if(isset($_SESSION['uname'])){
  include_once('includes/config.php');

  // Fetch total orders
  $orderQry = "SELECT COUNT(*) AS total_orders FROM orders";
  $orderRes = mysqli_query($conn, $orderQry);
  $orderRow = mysqli_fetch_assoc($orderRes);
  $totalOrders = $orderRow['total_orders'];

  // Fetch total users
  $userQry = "SELECT COUNT(*) AS total_users FROM users";
  $userRes = mysqli_query($conn, $userQry);
  $userRow = mysqli_fetch_assoc($userRes);
  $totalUsers = $userRow['total_users'];

  // Fetch total products
  $productQry = "SELECT COUNT(*) AS total_products FROM products";
  $productRes = mysqli_query($conn, $productQry);
  $productRow = mysqli_fetch_assoc($productRes);
  $totalProducts = $productRow['total_products'];

  // Fetch pageviews & bounce rate for last 7 days
  $analyticsQry = "
      SELECT DATE(created_at) as date,
             COUNT(*) as pageviews,
             ROUND(SUM(bounced)/COUNT(*)*100,2) as bounce_rate
      FROM pageviews
      WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
      GROUP BY DATE(created_at)
      ORDER BY DATE(created_at) ASC
  ";
  $analyticsRes = mysqli_query($conn, $analyticsQry);
  $dates = [];
  $pageviews = [];
  $bounce_rates = [];
  while($row = mysqli_fetch_assoc($analyticsRes)){
      $dates[] = $row['date'];
      $pageviews[] = $row['pageviews'];
      $bounce_rates[] = $row['bounce_rate'];
  }

  // Calculate average bounce rate for mini-box
  $avgBounce = !empty($bounce_rates) ? round(array_sum($bounce_rates)/count($bounce_rates),2) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <link rel="icon" type="image/png" href="admin/dist/img/mainbazaar.png">
  <title>Brother's Wear Dashboard</title>
  <?php include_once('includes/style.php'); ?>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
<?php include_once('includes/header.php'); ?>
<?php include_once('includes/sidebar.php'); ?>

<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6"><h1 class="m-0">Dashboard</h1></div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active">Dashboard</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <!-- Total Orders -->
        <div class="col-lg-3 col-6">
          <div class="small-box bg-info">
            <div class="inner"><h3><?php echo $totalOrders; ?></h3><p>New Orders</p></div>
            <div class="icon"><i class="ion ion-bag"></i></div>
            <a href="orders.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- Total Users -->
        <div class="col-lg-3 col-6">
          <div class="small-box bg-warning">
            <div class="inner"><h3><?php echo $totalUsers; ?></h3><p>User Registrations</p></div>
            <div class="icon"><i class="ion ion-person-add"></i></div>
            <a href="users.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <!-- Total Products -->
        <div class="col-lg-3 col-6">
          <div class="small-box bg-danger">
            <div class="inner"><h3><?php echo $totalProducts; ?></h3><p>Products</p></div>
            <div class="icon"><i class="ion ion-pie-graph"></i></div>
            <a href="products.php" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>
      </div>

      <!-- Charts Row -->
      <div class="row">
        <div class="col-md-6">
          <div class="card shadow rounded mb-4">
            <div class="card-header"><h3 class="card-title">Pageviews (Last 7 Days)</h3></div>
            <div class="card-body chart-card-body">
              <canvas id="pageviewsChart"></canvas>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="card shadow rounded mb-4">
            <div class="card-header"><h3 class="card-title">Bounce Rate (Last 7 Days)</h3></div>
            <div class="card-body chart-card-body">
              <canvas id="bounceChart"></canvas>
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
<script>
const dates = <?php echo json_encode($dates); ?>;
const pageviews = <?php echo json_encode($pageviews); ?>;
const bounce_rates = <?php echo json_encode($bounce_rates); ?>;

// Pageviews chart
const ctx1 = document.getElementById('pageviewsChart').getContext('2d');
const gradient1 = ctx1.createLinearGradient(0,0,0,400);
gradient1.addColorStop(0,'rgba(54, 162, 235, 0.4)');
gradient1.addColorStop(1,'rgba(54, 162, 235, 0.05)');

new Chart(ctx1, {
    type: 'line',
    data: { labels: dates, datasets: [{ label:'Pageviews', data: pageviews, backgroundColor: gradient1, borderColor:'rgba(54,162,235,1)', borderWidth:3, fill:true, tension:0.4, pointRadius:6 }] },
    options: { responsive:true, maintainAspectRatio:false, plugins:{ legend:{ display:true, position:'top' } }, scales:{ y:{ beginAtZero:true, title:{ display:true, text:'Pageviews' } } } }
});

// Bounce Rate chart
const ctx2 = document.getElementById('bounceChart').getContext('2d');
const gradient2 = ctx2.createLinearGradient(0,0,0,400);
gradient2.addColorStop(0,'rgba(255, 99, 132, 0.4)');
gradient2.addColorStop(1,'rgba(255, 99, 132, 0.05)');

new Chart(ctx2, {
    type: 'line',
    data: { labels: dates, datasets: [{ label:'Bounce Rate (%)', data:bounce_rates, backgroundColor: gradient2, borderColor:'rgba(255,99,132,1)', borderWidth:3, fill:true, tension:0.4, pointRadius:6 }] },
    options: { responsive:true, maintainAspectRatio:false, plugins:{ legend:{ display:true, position:'top' } }, scales:{ y:{ beginAtZero:true, max:100, title:{ display:true, text:'Bounce Rate (%)' } } } }
});
</script>
</body>
</html>

<?php
}else{
  $_SESSION['error']="You are not authorized to access this page without login";
  header("location:index.php");
}
?>
