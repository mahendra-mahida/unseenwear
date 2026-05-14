<?php
session_start();
if(isset($_SESSION['uname'])){
    include_once('includes/config.php');

    // Get total pageviews per day for last 7 days
    $qry_views = "
        SELECT DATE(created_at) as date, COUNT(*) as pageviews
        FROM pageviews
        WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
        GROUP BY DATE(created_at)
        ORDER BY DATE(created_at) ASC
    ";
    $res_views = mysqli_query($conn, $qry_views) or exit("Query failed: " . mysqli_error($conn));

    $dates = [];
    $pageviews = [];
    while($row = mysqli_fetch_assoc($res_views)){
        $dates[] = $row['date'];
        $pageviews[] = $row['pageviews'];
    }

    // Get bounce rate per day for last 7 days
    $qry_bounce = "
        SELECT DATE(created_at) as date,
               ROUND(SUM(bounced)/COUNT(*)*100,2) as bounce_rate
        FROM pageviews
        WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
        GROUP BY DATE(created_at)
        ORDER BY DATE(created_at) ASC
    ";
    $res_bounce = mysqli_query($conn, $qry_bounce) or exit("Query failed: " . mysqli_error($conn));

    $bounce_rates = [];
    while($row = mysqli_fetch_assoc($res_bounce)){
        $bounce_rates[] = $row['bounce_rate'];
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Mainbazaar | Analytics</title>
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
                    <div class="col-sm-6"><h1 class="m-0">Analytics Dashboard</h1></div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="homepage.php">Home</a></li>
                            <li class="breadcrumb-item active">Analytics</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">

                <!-- Pageviews Chart -->
                <div class="card shadow rounded mb-4">
                    <div class="card-header"><h3 class="card-title">Pageviews (Last 7 Days)</h3></div>
                    <div class="card-body chart-card-body">
                        <canvas id="pageviewsChart"></canvas>
                    </div>
                </div>

                <!-- Bounce Rate Chart -->
                <div class="card shadow rounded">
                    <div class="card-header"><h3 class="card-title">Bounce Rate (Last 7 Days)</h3></div>
                    <div class="card-body chart-card-body">
                        <canvas id="bounceChart"></canvas>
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

// Pageviews chart
const ctx1 = document.getElementById('pageviewsChart').getContext('2d');
const gradient1 = ctx1.createLinearGradient(0, 0, 0, 400);
gradient1.addColorStop(0, 'rgba(54, 162, 235, 0.4)');
gradient1.addColorStop(1, 'rgba(54, 162, 235, 0.05)');

new Chart(ctx1, {
    type: 'line',
    data: {
        labels: dates,
        datasets: [{
            label: 'Pageviews',
            data: <?php echo json_encode($pageviews); ?>,
            backgroundColor: gradient1,
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 3,
            fill: true,
            tension: 0.4,
            pointBackgroundColor: 'rgba(54, 162, 235, 1)',
            pointRadius: 6
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: true, position: 'top' } },
        scales: { y: { beginAtZero: true, title: { display: true, text: 'Pageviews' } } }
    }
});

// Bounce Rate chart
const ctx2 = document.getElementById('bounceChart').getContext('2d');
const gradient2 = ctx2.createLinearGradient(0, 0, 0, 400);
gradient2.addColorStop(0, 'rgba(255, 99, 132, 0.4)');
gradient2.addColorStop(1, 'rgba(255, 99, 132, 0.05)');

new Chart(ctx2, {
    type: 'line',
    data: {
        labels: dates,
        datasets: [{
            label: 'Bounce Rate (%)',
            data: <?php echo json_encode($bounce_rates); ?>,
            backgroundColor: gradient2,
            borderColor: 'rgba(255, 99, 132, 1)',
            borderWidth: 3,
            fill: true,
            tension: 0.4,
            pointBackgroundColor: 'rgba(255, 99, 132, 1)',
            pointRadius: 6
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: true, position: 'top' } },
        scales: { y: { beginAtZero: true, max: 100, title: { display: true, text: 'Bounce Rate (%)' } } }
    }
});
</script>

</body>
</html>

<?php
} else {
    $_SESSION['error'] = "You are not authorized to access this page without login";
    header("location:index.php");
}
?>
