<?php
session_start();
include 'includes/connection.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user_mail = $_SESSION['user'];
$product_id = intval($_GET['id']); 


$getUser = $conn->query("SELECT user_id FROM user WHERE mail_id = '$user_mail'");
if ($getUser->num_rows === 0) {
    die("User not found");
}
$user_row = $getUser->fetch_assoc();
$user_id = $user_row['user_id'];

$check = $conn->query("SELECT * FROM cart WHERE user_id = '$user_id' AND prodect_ID = '$product_id'");

if ($check->num_rows > 0) {
    
    $conn->query("UPDATE cart SET qty = qty + 1 WHERE user_id = '$user_id' AND prodect_ID = '$product_id'");
} else {
    
    $conn->query("INSERT INTO cart (prodect_ID, qty, added_at, user_id) VALUES ('$product_id', 1, NOW(), '$user_id')");
}

header("Location: cart.php");
exit();
?>
