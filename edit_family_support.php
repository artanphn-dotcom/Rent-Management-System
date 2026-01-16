<?php
session_start();
require 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$id = $_GET['id'] ?? '';
if($id){
    $stmt = $conn->prepare("DELETE FROM family_support WHERE support_id=:id");
    $stmt->execute(['id'=>$id]);
}

header("Location: family_support.php");
exit();
