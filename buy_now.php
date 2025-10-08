<?php
session_start();
include 'includes/connection.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user_mail = $_SESSION['user'];


$sql = "SELECT user_id FROM user WHERE mail_id = '$user_mail'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
$user_id = $row['user_id'] ?? 0;


$prodect_id = $_GET['id'] ?? 0;

if ($user_id && $prodect_id) {
   
    $check = $conn->query("SELECT * FROM cart WHERE user_id = '$user_id' AND prodect_id = '$prodect_id'");
    if ($check->num_rows > 0) {
   
        header("Location: checkout.php");
    } else {

        $insert = $conn->query("INSERT INTO cart (user_id, prodect_id, qty) VALUES ('$user_id', '$prodect_id', 1)");
        header("Location: checkout.php");
    }
} else {
    echo "Error: Missing product or user.";
}
?>
