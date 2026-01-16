<?php
// Make sure session is started and user is logged in
if(!isset($_SESSION)) session_start();

require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch logged-in username
$stmt = $conn->prepare("SELECT username FROM users WHERE user_id = :id");
$stmt->execute(['id'=>$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
$username = $user ? $user['username'] : "Landlord";
?>

<header style="background:#1f2937; color:white; padding:15px 30px; display:flex; justify-content:space-between; align-items:center;">
    <div style="font-size:22px; font-weight:bold;">🏠 RentManager</div>
    <nav style="display:flex; align-items:center; gap:15px;">
        Welcome, <strong><?php echo htmlspecialchars($username); ?></strong>
        <a href="dashboard.php" style="color:white; text-decoration:none; font-weight:500;">Dashboard</a>
        <a href="apartments.php" style="color:white; text-decoration:none; font-weight:500;">Apartments</a>
        <a href="tenants.php" style="color:white; text-decoration:none; font-weight:500;">Tenants</a>
        <a href="payments.php" style="color:white; text-decoration:none; font-weight:500;">Payments</a>
        <a href="family_support.php" style="color:white; text-decoration:none; font-weight:500;">Family Support</a>
        <a href="logout.php" style="color:white; text-decoration:none; font-weight:500;">Logout</a>
    </nav>
</header>

<style>
header nav a:hover {
    color: #2563eb;
    transition: 0.3s;
}
</style>
