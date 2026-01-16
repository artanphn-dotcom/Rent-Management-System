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

// Get tenant ID
$tenant_id = $_GET['id'] ?? null;
if (!$tenant_id) {
    header("Location: tenants.php");
    exit();
}

// Fetch the tenant record
$stmt = $conn->prepare("SELECT * FROM tenants WHERE tenant_id = :id");
$stmt->execute(['id'=>$tenant_id]);
$tenant = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$tenant) {
    header("Location: tenants.php");
    exit();
}

// Handle form submission
$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $_POST['full_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $apartment_id = $_POST['apartment_id'] ?? '';
    $move_in_date = $_POST['move_in_date'] ?? '';
    $move_out_date = $_POST['move_out_date'] ?? '';

    if ($full_name && $apartment_id) {
        $stmt = $conn->prepare("UPDATE tenants SET full_name=:full_name, email=:email, phone=:phone, apartment_id=:apartment_id, move_in_date=:move_in_date, move_out_date=:move_out_date WHERE tenant_id=:tenant_id");
        $stmt->execute([
            'full_name'=>$full_name,
            'email'=>$email,
            'phone'=>$phone,
            'apartment_id'=>$apartment_id,
            'move_in_date'=>$move_in_date,
            'move_out_date'=>$move_out_date,
            'tenant_id'=>$tenant_id
        ]);
        $message = "✅ Tenant updated successfully!";
        $tenant = array_merge($tenant, $_POST);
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
<title>Edit Tenant - RentManager</title>
<style>
    body { font-family: Arial, sans-serif; background:#f9fafb; margin:0; padding:0; }
    header { background:#1f2937; color:white; padding:15px 30px; display:flex; justify-content:space-between; align-items:center; }
    header nav a { color:white; text-decoration:none; margin-left:15px; }
    header nav a:hover { color:#2563eb; }
    .container { max-width:600px; margin:30px auto; background:white; padding:25px; border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,0.1); }
    h1 { margin-bottom:20px; color:#1f2937; }
    label { font-weight:bold; display:block; margin-top:12px; }
    input { width:100%; padding:10px; margin-top:5px; border:1px solid #ccc; border-radius:8px; }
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
        <a href="tenants.php">Tenants</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="container">
    <h1>Edit Tenant</h1>
    <?php if($message): ?>
        <div class="msg"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <form method="post">
        <label for="full_name">Full Name</label>
        <input type="text" name="full_name" id="full_name" value="<?php echo htmlspecialchars($tenant['full_name']); ?>" required>

        <label for="email">Email</label>
        <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($tenant['email']); ?>">

        <label for="phone">Phone</label>
        <input type="text" name="phone" id="phone" value="<?php echo htmlspecialchars($tenant['phone']); ?>">

        <label for="apartment_id">Apartment ID</label>
        <input type="number" name="apartment_id" id="apartment_id" value="<?php echo htmlspecialchars($tenant['apartment_id']); ?>" required>

        <label for="move_in_date">Move-in Date</label>
        <input type="date" name="move_in_date" id="move_in_date" value="<?php echo htmlspecialchars($tenant['move_in_date']); ?>">

        <label for="move_out_date">Move-out Date</label>
        <input type="date" name="move_out_date" id="move_out_date" value="<?php echo htmlspecialchars($tenant['move_out_date']); ?>">

        <button type="submit">Update Tenant</button>
    </form>
</div>

</body>
</html>
