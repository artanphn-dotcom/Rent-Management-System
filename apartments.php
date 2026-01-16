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

// Handle search
$search = '';
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
    $stmt = $conn->prepare("SELECT * FROM apartments WHERE address LIKE ? OR unit_number LIKE ? ORDER BY apartment_id DESC");
    $stmt->execute(["%$search%", "%$search%"]);
} else {
    $stmt = $conn->query("SELECT * FROM apartments ORDER BY apartment_id DESC");
}
$apartments = $stmt->fetchAll(PDO::FETCH_ASSOC);

// CSV Export
if (isset($_GET['export_csv'])) {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="apartments.csv"');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['Apartment ID','Address','Unit Number','Monthly Rent']);
    foreach ($apartments as $a) {
        fputcsv($output, [$a['apartment_id'],$a['address'],$a['unit_number'],$a['monthly_rent']]);
    }
    fclose($output);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Apartments - RentManager</title>
<style>
    body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background:#f4f6f8; margin:0; padding:0; }
    header { background:#1f2937; color:white; padding:15px 30px; display:flex; justify-content:space-between; align-items:center; }
    header nav a { color:white; text-decoration:none; margin-left:15px; font-weight:500; }
    header nav a:hover { color:#2563eb; }
    .container { width:95%; max-width:1200px; margin:20px auto; }
    h1 { font-size:28px; color:#1f2937; margin-bottom:20px; }
    .actions { display:flex; flex-wrap:wrap; gap:10px; margin-bottom:20px; }
    .actions input[type=text] { padding:8px 12px; border-radius:8px; border:1px solid #ccc; width:220px; transition:0.3s; }
    .actions input[type=text]:focus { border-color:#2563eb; box-shadow:0 0 5px rgba(37,99,235,0.3); outline:none; }
    .actions button, .actions a { background:#2563eb; color:white; padding:8px 14px; border-radius:8px; text-decoration:none; border:none; cursor:pointer; font-weight:500; transition:0.3s; }
    .actions a.export { background:#10b981; }
    .actions a.add { background:#2563eb; }
    .actions button:hover, .actions a:hover { opacity:0.9; transform: translateY(-2px); }
    table { width:100%; border-collapse:collapse; background:white; border-radius:12px; overflow:hidden; box-shadow:0 2px 10px rgba(0,0,0,0.05); transition:0.3s; }
    th, td { padding:12px 15px; text-align:left; }
    th { background:#f3f4f6; color:#374151; text-transform:uppercase; font-size:14px; }
    tr:nth-child(even) { background:#f9fafb; }
    tr:hover { background:#e0f2fe; transform:scale(1.01); transition:0.2s; }
    a.edit { color:#2563eb; text-decoration:none; font-weight:500; margin-right:10px; }
    a.delete { color:#ef4444; text-decoration:none; font-weight:500; }
    @media(max-width:768px){
        table, thead, tbody, th, td, tr { display:block; }
        th { display:none; }
        td { display:flex; justify-content:space-between; padding:10px; border-bottom:1px solid #ddd; }
        td::before { content: attr(data-label); font-weight:bold; color:#374151; }
    }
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
    <h1>Apartments</h1>

    <div class="actions">
        <form method="get" style="display:flex; gap:10px;">
            <input type="text" name="search" placeholder="Search by address or unit..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit">Search</button>
        </form>
        <a href="?export_csv=1" class="export">Export CSV</a>
        <a href="add_apartment.php" class="add">Add Apartment</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Address</th>
                <th>Unit Number</th>
                <th>Monthly Rent</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if($apartments): ?>
                <?php foreach($apartments as $a): ?>
                <tr>
                    <td data-label="ID"><?php echo $a['apartment_id']; ?></td>
                    <td data-label="Address"><?php echo htmlspecialchars($a['address']); ?></td>
                    <td data-label="Unit Number"><?php echo htmlspecialchars($a['unit_number']); ?></td>
                    <td data-label="Monthly Rent">$<?php echo number_format($a['monthly_rent'] ?? 0,2); ?></td>
                    <td data-label="Actions">
                        <a href="edit_apartment.php?id=<?php echo $a['apartment_id']; ?>" class="edit">Edit</a>
                        <a href="delete_apartment.php?id=<?php echo $a['apartment_id']; ?>" class="delete" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align:center; padding:20px; color:#6b7280;">No apartments found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
