<?php
session_start();
include 'includes/connection.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user_mail = $_SESSION['user'];
$userQuery = $conn->query("SELECT user_id FROM user WHERE mail_id = '$user_mail'");
if ($userQuery->num_rows === 0) {
    die("User not found");
}
$userData = $userQuery->fetch_assoc();
$user_id = $userData['user_id'];

$cartItems = $conn->query("SELECT * FROM cart WHERE user_id = '$user_id'");
if ($cartItems->num_rows === 0) {
    echo "<script>alert('Your cart is empty!'); window.location.href='cart.php';</script>";
    exit();
}

while ($item = $cartItems->fetch_assoc()) {
    $product_id = $item['prodect_ID']; 
    $qty = $item['qty'];

    $product = $conn->query("SELECT prodect_price FROM prodect WHERE prodect_id = '$product_id'");
    if ($product && $product->num_rows > 0) {
        $productData = $product->fetch_assoc();
        $price = $productData['prodect_price'];
        $total_price = $price * $qty;

        $conn->query("INSERT INTO orders (user_id, product_id, quantity, total_price)
                      VALUES ('$user_id', '$product_id', '$qty', '$total_price')");
    }
}
$conn->query("DELETE FROM cart WHERE user_id = '$user_id'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Order Placed</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>

<body class="bg-light d-flex align-items-center" style="min-height: 100vh;">


  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-6 col-md-8 col-sm-10">
        <div class="card shadow-sm text-center">
          <div class="card-body">
            <h2 class="text-success mb-3">✅ Order Confirmed</h2>
            <p class="lead">Your order has been placed successfully!</p>
            <a href="home.php" class="btn btn-primary mt-3">Back to Home</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
 

</html>
