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

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name   = $_POST['full_name'];
    $email       = $_POST['email'];
    $phone       = $_POST['phone'];
    $apartment_id= $_POST['apartment_id'];
    $move_in     = $_POST['move_in_date'];
    $move_out    = $_POST['move_out_date'];

    $stmt = $conn->prepare("INSERT INTO tenants (full_name,email,phone,apartment_id,move_in_date,move_out_date) 
                            VALUES (:full_name,:email,:phone,:apartment_id,:move_in,:move_out)");
    $stmt->execute([
        'full_name'   => $full_name,
        'email'       => $email,
        'phone'       => $phone,
        'apartment_id'=> $apartment_id,
        'move_in'     => $move_in,
        'move_out'    => $move_out
    ]);

    header("Location: tenants.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Tenant - RentManager</title>
<style>
    body { font-family: 'Segoe UI', sans-serif; background:#f4f6f8; margin:0; padding:0; }
    header { background:#1f2937; color:white; padding:15px 30px; display:flex; justify-content:space-between; align-items:center; }
    header nav a { color:white; text-decoration:none; margin-left:15px; font-weight:500; }
    .container { width:95%; max-width:700px; margin:30px auto; background:#fff; border-radius:12px; padding:25px; box-shadow:0 2px 10px rgba(0,0,0,0.1); }
    h1 { color:#1f2937; margin-bottom:20px; }
    form { display:flex; flex-direction:column; gap:15px; }
    input, select { padding:10px; border-radius:8px; border:1px solid #ccc; }
    button { padding:10px; background:#2563eb; color:white; border:none; border-radius:8px; cursor:pointer; font-weight:500; }
    button:hover { opacity:0.9; }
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
    <h1>Add Tenant</h1>
    <form method="POST">
        <input type="text" name="full_name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="phone" placeholder="Phone" required>
        <input type="number" name="apartment_id" placeholder="Apartment ID" required>
        <label>Move-in Date:</label>
        <input type="date" name="move_in_date">
        <label>Move-out Date:</label>
        <input type="date" name="move_out_date">
        <button type="submit">Save Tenant</button>
    </form>
</div>

</body>
</html>
