<?php
session_start();
if (isset($_SESSION['uname'])) {
    include_once('includes/config.php');

    // Get bounce rate per day for last 7 days
    $qry = "
        SELECT DATE(created_at) as date,
               ROUND(SUM(bounced)/COUNT(*)*100,2) as bounce_rate
        FROM pageviews
        WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
        GROUP BY DATE(created_at)
        ORDER BY DATE(created_at) ASC
    ";
    $result = mysqli_query($conn, $qry) or exit("Query failed: " . mysqli_error($conn));

    $dates = [];
    $bounce_rates = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $dates[] = $row['date'];
        $bounce_rates[] = $row['bounce_rate'];
    }
?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <title>Brother's Wear | Bounce Rate</title>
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
                            <div class="col-sm-6">
                                <h1 class="m-0">Bounce Rate</h1>
                            </div>
                            <div class="col-sm-6">
                                <ol class="breadcrumb float-sm-right">
                                    <li class="breadcrumb-item"><a href="homepage.php">Home</a></li>
                                    <li class="breadcrumb-item active">Bounce Rate</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <section class="content">
                    <div class="card shadow rounded">
                        <div class="card-header">
                            <h3 class="card-title">Bounce Rate Chart (Last 7 Days)</h3>
                        </div>
                        <div class="card-body chart-card-body">
                            <canvas id="bounceChart"></canvas>
                        </div>
                    </div>

                </section>
            </div>

            <?php include_once('includes/footer.php'); ?>
        </div>

        <?php include_once('includes/script.php'); ?>
        <script>
            const ctx = document.getElementById('bounceChart').getContext('2d');

            // Gradient background for the line
            const gradient = ctx.createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, 'rgba(255, 99, 132, 0.4)');
            gradient.addColorStop(1, 'rgba(255, 99, 132, 0.05)');

            const bounceChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: <?php echo json_encode($dates); ?>,
                    datasets: [{
                        label: 'Bounce Rate (%)',
                        data: <?php echo json_encode($bounce_rates); ?>,
                        backgroundColor: gradient,
                        borderColor: 'rgba(255, 99, 132, 1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4, // smooth curves
                        pointBackgroundColor: 'rgba(255, 99, 132, 1)',
                        pointRadius: 6,
                        pointHoverRadius: 8,
                        pointHoverBackgroundColor: 'rgba(54, 162, 235, 1)',
                        pointHoverBorderColor: '#fff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            labels: {
                                font: {
                                    size: 14
                                },
                                padding: 20
                            }
                        },
                        tooltip: {
                            enabled: true,
                            mode: 'index',
                            intersect: false,
                            backgroundColor: 'rgba(0,0,0,0.7)',
                            titleFont: {
                                size: 16
                            },
                            bodyFont: {
                                size: 14
                            },
                            padding: 10
                        }
                    },
                    interaction: {
                        mode: 'nearest',
                        axis: 'x',
                        intersect: false
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100,
                            title: {
                                display: true,
                                text: 'Bounce Rate (%)',
                                font: {
                                    size: 14
                                }
                            },
                            ticks: {
                                stepSize: 10
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Date',
                                font: {
                                    size: 14
                                }
                            },
                            grid: {
                                display: false
                            }
                        }
                    }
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