<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$payment_id = $_GET['id'] ?? null;
if ($payment_id) {
    $stmt = $conn->prepare("DELETE FROM rent_payments WHERE payment_id = :id");
    $stmt->execute(['id'=>$payment_id]);
}

header("Location: payments.php");
exit();
