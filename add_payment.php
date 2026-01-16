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

// Fetch tenants and apartments
$tenants = $conn->query("SELECT tenant_id, full_name FROM tenants ORDER BY full_name ASC")->fetchAll(PDO::FETCH_ASSOC);
$apartments = $conn->query("SELECT apartment_id, address, unit_number FROM apartments ORDER BY address ASC")->fetchAll(PDO::FETCH_ASSOC);

$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tenant_id = $_POST['tenant_id'] ?? '';
    $apartment_id = $_POST['apartment_id'] ?? '';
    $amount = $_POST['amount'] ?? '';
    $payment_month = $_POST['payment_month'] ?? '';
    $payment_date = $_POST['payment_date'] ?? '';
    $status = $_POST['status'] ?? 'Pending';

    if ($tenant_id && $apartment_id && $amount && $payment_month && $payment_date) {
        $stmt = $conn->prepare("INSERT INTO rent_payments (tenant_id, apartment_id, amount, payment_month, payment_date, status) VALUES (:tenant_id, :apartment_id, :amount, :payment_month, :payment_date, :status)");
        $stmt->execute([
            'tenant_id'=>$tenant_id,
            'apartment_id'=>$apartment_id,
            'amount'=>$amount,
            'payment_month'=>$payment_month,
            'payment_date'=>$payment_date,
            'status'=>$status
        ]);
        $message = "✅ Payment added successfully!";
    } else {
        $message = "⚠️ Please fill all required fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Payment - RentManager</title>
<style>
    body { font-family: Arial, sans-serif; background:#f9fafb; margin:0; padding:0; }
    header { background:#1f2937; color:white; padding:15px 30px; display:flex; justify-content:space-between; align-items:center; }
    header nav a { color:white; text-decoration:none; margin-left:15px; }
    header nav a:hover { color:#2563eb; }
    .container { max-width:600px; margin:30px auto; background:white; padding:25px; border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,0.1); }
    h1 { margin-bottom:20px; color:#1f2937; }
    label { font-weight:bold; display:block; margin-top:12px; }
    select, input { width:100%; padding:10px; margin-top:5px; border:1px solid #ccc; border-radius:8px; }
    button { margin-top:20px; background:#2563eb; color:white; padding:10px 15px; border:none; border-radius:8px; cursor:pointer; font-weight:600; }
    button:hover { background:#1d4ed8; }
    .msg { margin-top:15px; font-weight:bold; }
</style>
</head>
<body>

<header>
    <div style="font-size:20px; font-weight:bold;">🏠 RentManager</div>
    <nav>
        Welcome, <strong><?php echo htmlspecialchars($username); ?></strong>
        <a href="dashboard.php">Dashboard</a>
        <a href="payments.php">Payments</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="container">
    <h1>Add Payment</h1>
    <?php if($message): ?>
        <div class="msg"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <form method="post">
        <label for="tenant_id">Tenant</label>
        <select name="tenant_id" id="tenant_id" required>
            <option value="">Select Tenant</option>
            <?php foreach($tenants as $t): ?>
                <option value="<?php echo $t['tenant_id']; ?>"><?php echo htmlspecialchars($t['full_name']); ?></option>
            <?php endforeach; ?>
        </select>

        <label for="apartment_id">Apartment</label>
        <select name="apartment_id" id="apartment_id" required>
            <option value="">Select Apartment</option>
            <?php foreach($apartments as $a): ?>
                <option value="<?php echo $a['apartment_id']; ?>"><?php echo htmlspecialchars($a['address'].' '.$a['unit_number']); ?></option>
            <?php endforeach; ?>
        </select>

        <label for="amount">Amount</label>
        <input type="number" step="0.01" name="amount" id="amount" required>

        <label for="payment_month">Payment Month</label>
        <input type="month" name="payment_month" id="payment_month" required>

        <label for="payment_date">Payment Date</label>
        <input type="date" name="payment_date" id="payment_date" required>

        <label for="status">Status</label>
        <select name="status" id="status" required>
            <option value="Paid">Paid</option>
            <option value="Pending">Pending</option>
            <option value="Overdue">Overdue</option>
        </select>

        <button type="submit">Add Payment</button>
    </form>
</div>

</body>
</html>
