<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$tenant_id = $_GET['id'] ?? null;
if ($tenant_id) {
    $stmt = $conn->prepare("DELETE FROM tenants WHERE tenant_id = :id");
    $stmt->execute(['id'=>$tenant_id]);
}

header("Location: tenants.php");
exit();
