<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require 'db.php';

// Fetch logged-in username
$stmt = $conn->prepare("SELECT username FROM users WHERE user_id = :id");
$stmt->execute(['id'=>$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
$username = $user ? $user['username'] : "Landlord";

// Dashboard metrics
$total_apartments = $conn->query("SELECT COUNT(*) FROM apartments")->fetchColumn() ?? 0;
$total_tenants = $conn->query("SELECT COUNT(*) FROM tenants")->fetchColumn() ?? 0;
$total_payments = $conn->query("SELECT COUNT(*) FROM rent_payments")->fetchColumn() ?? 0;
$total_collected = $conn->query("SELECT SUM(amount) FROM rent_payments WHERE status='Paid'")->fetchColumn() ?? 0;
$pending_payments = $conn->query("SELECT COUNT(*) FROM rent_payments WHERE status='Pending'")->fetchColumn() ?? 0;

// Monthly collected rent
$monthly_stmt = $conn->query("
    SELECT DATE_FORMAT(payment_date,'%Y-%m') AS month, SUM(amount) AS total
    FROM rent_payments
    WHERE status='Paid'
    GROUP BY month
    ORDER BY month ASC
");
$months = $totals = [];
while ($row = $monthly_stmt->fetch(PDO::FETCH_ASSOC)) {
    $months[] = $row['month'];
    $totals[] = (float)$row['total'];
}

// Monthly pending payments
$pending_stmt = $conn->query("
    SELECT DATE_FORMAT(payment_date,'%Y-%m') AS month, COUNT(*) AS total
    FROM rent_payments
    WHERE status='Pending'
    GROUP BY month
    ORDER BY month ASC
");
$pending_months = $pending_totals = [];
while ($row = $pending_stmt->fetch(PDO::FETCH_ASSOC)) {
    $pending_months[] = $row['month'];
    $pending_totals[] = (int)$row['total'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard - RentManager</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
    body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background:#f4f6f8; margin:0; padding:0; }
    header { background:#1f2937; color:white; padding:15px 30px; display:flex; justify-content:space-between; align-items:center; }
    header nav a { color:white; text-decoration:none; margin-left:15px; font-weight:500; }
    header nav a:hover { color:#2563eb; }
    .container { width:95%; max-width:1200px; margin:20px auto; }
    h1 { font-size:28px; color:#1f2937; margin-bottom:20px; }
    .cards { display:flex; flex-wrap:wrap; gap:20px; margin-bottom:30px; }
    .card { background:white; flex:1 1 200px; padding:20px; border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,0.05); transition:0.3s; }
    .card:hover { box-shadow:0 4px 20px rgba(0,0,0,0.1); }
    .card h2 { margin:0; font-size:16px; color:#374151; font-weight:500; }
    .card p { font-size:24px; font-weight:bold; margin-top:10px; color:#2563eb; }
    .card.green p { color:#10b981; }
    .card.yellow p { color:#f59e0b; }
    .charts { display:flex; flex-wrap:wrap; gap:20px; }
    .chart-container { background:white; flex:1 1 400px; padding:20px; border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,0.05); }
</style>
</head>
<body>

<header>
    <div style="font-size:22px; font-weight:bold;">🏠 RentManager</div>
    <nav>
        Welcome, <strong><?php echo htmlspecialchars($username); ?></strong>
        <a href="dashboard.php">Dashboard</a>
        <a href="apartments.php">Apartments</a>
        <a href="tenants.php">Tenants</a>
        <a href="payments.php">Payments</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="container">
    <h1>Dashboard</h1>

    <!-- Cards -->
    <div class="cards">
        <div class="card">
            <h2>Total Apartments</h2>
            <p><?php echo $total_apartments; ?></p>
        </div>
        <div class="card">
            <h2>Total Tenants</h2>
            <p><?php echo $total_tenants; ?></p>
        </div>
        <div class="card">
            <h2>Total Payments</h2>
            <p><?php echo $total_payments; ?></p>
        </div>
        <div class="card green">
            <h2>Collected Rent</h2>
            <p>$<?php echo number_format($total_collected,2); ?></p>
        </div>
        <div class="card yellow" style="flex:1 1 100%;">
            <h2>Pending Payments</h2>
            <p><?php echo $pending_payments; ?></p>
        </div>
    </div>

    <!-- Charts -->
    <div class="charts">
        <div class="chart-container">
            <h2>Monthly Collected Rent</h2>
            <canvas id="collectedChart"></canvas>
        </div>
        <div class="chart-container">
            <h2>Monthly Pending Payments</h2>
            <canvas id="pendingChart"></canvas>
        </div>
    </div>
</div>

<script>
const collectedCtx = document.getElementById('collectedChart').getContext('2d');
new Chart(collectedCtx, {
    type:'bar',
    data:{
        labels: <?php echo json_encode($months); ?>,
        datasets:[{
            label:'Collected Rent ($)',
            data: <?php echo json_encode($totals); ?>,
            backgroundColor:'rgba(37,99,235,0.7)',
            borderColor:'rgba(37,99,235,1)',
            borderWidth:1
        }]
    },
    options:{
        responsive:true,
        plugins:{legend:{display:false}},
        scales:{y:{beginAtZero:true}}
    }
});

const pendingCtx = document.getElementById('pendingChart').getContext('2d');
new Chart(pendingCtx, {
    type:'line',
    data:{
        labels: <?php echo json_encode($pending_months); ?>,
        datasets:[{
            label:'Pending Payments',
            data: <?php echo json_encode($pending_totals); ?>,
            backgroundColor:'rgba(245,158,11,0.2)',
            borderColor:'rgba(245,158,11,1)',
            borderWidth:2,
            fill:true,
            tension:0.3
        }]
    },
    options:{
        responsive:true,
        plugins:{legend:{display:false}},
        scales:{y:{beginAtZero:true}}
    }
});
</script>

</body>
</html>
