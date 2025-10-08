<?php
session_start();
include 'includes/connection.php';

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

$user_mail = $_SESSION['user'];


$user_sql = "SELECT user_id FROM user WHERE mail_id = '$user_mail'";
$user_result = $conn->query($user_sql);

if ($user_result->num_rows > 0) {
    $user_row = $user_result->fetch_assoc();
    $user_id = $user_row['user_id'];

    if (isset($_GET['prodect_ID'])) {
        $product_id = intval($_GET['prodect_ID']);

       $check_sql = "SELECT * FROM wishlist WHERE user_id = $user_id AND product_id = $product_id";
        $check_result = $conn->query($check_sql);

        if ($check_result->num_rows === 0) {

            $insert_sql = "INSERT INTO wishlist (user_id, product_id) VALUES ($user_id, $product_id)";
            if ($conn->query($insert_sql) === TRUE) {
                header("Location: wishlist.php?added=1");
                exit();
            } else {
                echo "❌ Insert error: " . $conn->error;
            }
        } else {

            $delete_sql = "DELETE FROM wishlist WHERE user_id = $user_id AND product_id = $product_id";
            if ($conn->query($delete_sql) === TRUE) {
                header("Location: wishlist.php?removed=1");
                exit();
            } else {
                echo "❌ Delete error: " . $conn->error;
            }
        }
    } else {
        echo "❌ Product ID missing in URL!";
    }
} else {
    echo "❌ User not found!";
}
