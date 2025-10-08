<?php
session_start();
include 'includes/connection.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user_mail = $_SESSION['user'];
if (is_array($user_mail)) {
    $user_mail = $user_mail[0];
}

// Get user_id from DB
$userQuery = $conn->query("SELECT user_id FROM user WHERE mail_id = '$user_mail'");
if (!$userQuery || $userQuery->num_rows === 0) {
    die("User not found");
}
$userData = $userQuery->fetch_assoc();
$user_id = $userData['user_id'];

// Get POST data
$product_id = $_POST['product_id'] ?? 0;
$qty = $_POST['qty'] ?? 1;
$total_price = $_POST['total'] ?? 0;

// Insert order record
$stmt = $conn->prepare("INSERT INTO orders (user_id, product_id, quantity, total_price) VALUES (?, ?, ?, ?)");
$stmt->bind_param("iiid", $user_id, $product_id, $qty, $total_price);
$stmt->execute();
$stmt->close();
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
