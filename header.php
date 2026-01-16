<?php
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

<header style="background: linear-gradient(90deg, #2563eb, #1d4ed8); color:white; padding:20px 40px; display:flex; justify-content:space-between; align-items:center; border-bottom-left-radius:20px; border-bottom-right-radius:20px; box-shadow:0 4px 12px rgba(0,0,0,0.1);">
    <div style="display:flex; align-items:center; gap:15px;">
        <div style="font-size:28px; font-weight:bold;">🏠 RentManager</div>
        <span style="font-size:16px; opacity:0.85;">Welcome, <strong><?php echo htmlspecialchars($username); ?></strong></span>
    </div>
    <div style="display:flex; gap:20px; align-items:center;">
        <a href="dashboard.php" style="color:white; text-decoration:none; font-weight:600; padding:8px 12px; border-radius:8px; transition:0.3s; background:rgba(255,255,255,0.1);">Dashboard</a>
        <a href="apartments.php" style="color:white; text-decoration:none; font-weight:600; padding:8px 12px; border-radius:8px; transition:0.3s; background:rgba(255,255,255,0.1);">Apartments</a>
        <a href="tenants.php" style="color:white; text-decoration:none; font-weight:600; padding:8px 12px; border-radius:8px; transition:0.3s; background:rgba(255,255,255,0.1);">Tenants</a>
        <a href="payments.php" style="color:white; text-decoration:none; font-weight:600; padding:8px 12px; border-radius:8px; transition:0.3s; background:rgba(255,255,255,0.1);">Payments</a>
        <a href="family_support.php" style="color:white; text-decoration:none; font-weight:600; padding:8px 12px; border-radius:8px; transition:0.3s; background:rgba(255,255,255,0.1);">Family Support</a>
        <a href="logout.php" style="color:white; text-decoration:none; font-weight:600; padding:8px 12px; border-radius:8px; transition:0.3s; background:rgba(255,255,255,0.1);">Logout</a>
    </div>
</header>

<style>
header a:hover {
    background: rgba(255,255,255,0.2);
    transform: translateY(-2px);
    transition:0.3s;
}
@media(max-width:768px){
    header {
        flex-direction: column;
        align-items: flex-start;
        gap:10px;
        padding:20px;
    }
    header div:last-child {
        flex-wrap: wrap;
    }
    header a {
        margin-bottom:5px;
    }
}
</style>
