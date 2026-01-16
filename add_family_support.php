<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

require 'db.php';

// Logged-in username
$stmt = $conn->prepare("SELECT username FROM users WHERE user_id = :id");
$stmt->execute(['id'=>$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
$username = $user ? $user['username'] : "Landlord";

$message = "";
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $month_year = $_POST['month_year'] ?? '';
    $amount = $_POST['amount'] ?? '';
    $recipient = $_POST['recipient'] ?? '';
    $notes = $_POST['notes'] ?? '';

    if($month_year && $amount && $recipient){
        $stmt = $conn->prepare("INSERT INTO family_support (month_year, amount, recipient, notes) VALUES (:month_year, :amount, :recipient, :notes)");
        $stmt->execute([
            'month_year'=>$month_year,
            'amount'=>$amount,
            'recipient'=>$recipient,
            'notes'=>$notes
        ]);
        $message = "✅ Record added successfully!";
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
<title>Add Family Support - RentManager</title>
<style>
body{font-family:Arial,sans-serif;background:#f4f6f8;margin:0;padding:0;}
header{background:#1f2937;color:white;padding:15px 30px;display:flex;justify-content:space-between;align-items:center;}
header nav a{color:white;text-decoration:none;margin-left:15px;}
header nav a:hover{color:#2563eb;}
.container{max-width:600px;margin:30px auto;background:white;padding:25px;border-radius:12px;box-shadow:0 2px 10px rgba(0,0,0,0.1);}
h1{margin-bottom:20px;color:#1f2937;}
label{font-weight:bold;display:block;margin-top:12px;}
input, textarea{width:100%;padding:10px;margin-top:5px;border:1px solid #ccc;border-radius:8px;}
button{margin-top:20px;background:#2563eb;color:white;padding:10px 15px;border:none;border-radius:8px;cursor:pointer;font-weight:600;}
button:hover{background:#1d4ed8;}
.msg{margin-top:15px;font-weight:bold;}
</style>
</head>
<body>

<header>
<div style="font-size:20px;font-weight:bold;">🏠 RentManager</div>
<nav>
Welcome, <strong><?php echo htmlspecialchars($username); ?></strong>
<a href="dashboard.php">Dashboard</a>
<a href="family_support.php">Family Support</a>
<a href="logout.php">Logout</a>
</nav>
</header>

<div class="container">
<h1>Add Family Support Record</h1>
<?php if($message): ?>
<div class="msg"><?php echo htmlspecialchars($message); ?></div>
<?php endif; ?>

<form method="post">
<label for="month_year">Month</label>
<input type="month" name="month_year" id="month_year" required>

<label for="amount">Amount</label>
<input type="number" step="0.01" name="amount" id="amount" required>

<label for="recipient">Recipient</label>
<input type="text" name="recipient" id="recipient" value="Mother" required>

<label for="notes">Notes</label>
<textarea name="notes" id="notes" rows="3"></textarea>

<button type="submit">Add Record</button>
</form>
</div>

</body>
</html>
