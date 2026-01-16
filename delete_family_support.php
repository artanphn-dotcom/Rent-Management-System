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

// Handle search
$search = '';
if(isset($_GET['search'])){
    $search = trim($_GET['search']);
    $stmt = $conn->prepare("SELECT * FROM family_support WHERE recipient LIKE ? OR notes LIKE ? ORDER BY month_year DESC");
    $stmt->execute(["%$search%", "%$search%"]);
} else {
    $stmt = $conn->query("SELECT * FROM family_support ORDER BY month_year DESC");
}
$records = $stmt->fetchAll(PDO::FETCH_ASSOC);

// CSV Export
if(isset($_GET['export_csv'])){
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="family_support.csv"');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['ID','Month','Amount','Recipient','Notes']);
    foreach($records as $r){
        fputcsv($output, [$r['support_id'],$r['month_year'],$r['amount'],$r['recipient'],$r['notes']]);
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
<title>Family Support - RentManager</title>
<style>
body{font-family:Arial,sans-serif;background:#f4f6f8;margin:0;padding:0;}
header{background:#1f2937;color:white;padding:15px 30px;display:flex;justify-content:space-between;align-items:center;}
header nav a{color:white;text-decoration:none;margin-left:15px;}
header nav a:hover{color:#2563eb;}
.container{width:95%;max-width:1200px;margin:20px auto;}
h1{font-size:28px;color:#1f2937;margin-bottom:20px;}
.actions{display:flex;flex-wrap:wrap;gap:10px;margin-bottom:20px;}
.actions input[type=text]{padding:8px 12px;border-radius:8px;border:1px solid #ccc;width:220px;}
.actions button,.actions a{background:#2563eb;color:white;padding:8px 14px;border-radius:8px;text-decoration:none;border:none;cursor:pointer;font-weight:500;}
.actions a.export{background:#10b981;}
.actions a.add{background:#2563eb;}
.actions button:hover,.actions a:hover{opacity:0.9;transform: translateY(-2px);}
table{width:100%;border-collapse:collapse;background:white;border-radius:12px;overflow:hidden;box-shadow:0 2px 10px rgba(0,0,0,0.05);}
th,td{padding:12px 15px;text-align:left;}
th{background:#f3f4f6;color:#374151;text-transform:uppercase;font-size:14px;}
tr:nth-child(even){background:#f9fafb;}
tr:hover{background:#e0f2fe;transform:scale(1.01);transition:0.2s;}
a.edit{color:#2563eb;text-decoration:none;font-weight:500;margin-right:10px;}
a.delete{color:#ef4444;text-decoration:none;font-weight:500;}
@media(max-width:768px){table,thead,tbody,th,td,tr{display:block;}th{display:none;}td{display:flex;justify-content:space-between;padding:10px;border-bottom:1px solid #ddd;}td::before{content: attr(data-label);font-weight:bold;color:#374151;}}
</style>
</head>
<body>

<header>
<div style="font-size:22px;font-weight:bold;">🏠 RentManager</div>
<nav>
Welcome, <strong><?php echo htmlspecialchars($username); ?></strong>
<a href="dashboard.php">Dashboard</a>
<a href="family_support.php">Family Support</a>
<a href="logout.php">Logout</a>
</nav>
</header>

<div class="container">
<h1>Family Support</h1>

<div class="actions">
<form method="get" style="display:flex;gap:10px;">
<input type="text" name="search" placeholder="Search..." value="<?php echo htmlspecialchars($search); ?>">
<button type="submit">Search</button>
</form>
<a href="?export_csv=1" class="export">Export CSV</a>
<a href="add_family_support.php" class="add">Add Record</a>
</div>

<table>
<thead>
<tr>
<th>ID</th>
<th>Month</th>
<th>Amount</th>
<th>Recipient</th>
<th>Notes</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php if($records): ?>
<?php foreach($records as $r): ?>
<tr>
<td data-label="ID"><?php echo $r['support_id']; ?></td>
<td data-label="Month"><?php echo htmlspecialchars($r['month_year']); ?></td>
<td data-label="Amount">$<?php echo number_format($r['amount'],2); ?></td>
<td data-label="Recipient"><?php echo htmlspecialchars($r['recipient']); ?></td>
<td data-label="Notes"><?php echo htmlspecialchars($r['notes']); ?></td>
<td data-label="Actions">
<a href="edit_family_support.php?id=<?php echo $r['support_id']; ?>" class="edit">Edit</a>
<a href="delete_family_support.php?id=<?php echo $r['support_id']; ?>" class="delete" onclick="return confirm('Are you sure?')">Delete</a>
</td>
</tr>
<?php endforeach; ?>
<?php else: ?>
<tr>
<td colspan="6" style="text-align:center;padding:20px;color:#6b7280;">No records found.</td>
</tr>
<?php endif; ?>
</tbody>
</table>
</div>

</body>
</html>
