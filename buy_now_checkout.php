<?php
session_start();
include 'includes/connection.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$product_id = $_GET['id'] ?? 0;
$user_mail = $_SESSION['user'];

// If user mail is stored as array accidentally
if (is_array($user_mail)) {
    $user_mail = $user_mail[0];
}

// Get user_id
$userQuery = $conn->query("SELECT user_id FROM user WHERE mail_id = '$user_mail'");
if (!$userQuery || $userQuery->num_rows === 0) {
    die("User not found");
}
$userData = $userQuery->fetch_assoc();
$user_id = $userData['user_id'];

// Get product info
$productQuery = $conn->query("SELECT * FROM prodect WHERE prodect_ID = '$product_id'");
if (!$productQuery || $productQuery->num_rows === 0) {
    die("Product not found");
}
$product = $productQuery->fetch_assoc();

$qty = 1;
$subtotal = $product['prodect_price'] * $qty;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Buy Now - Stylish T-Shirts</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
  <h3 class="mb-4 text-center">Buy Now</h3>

  <table class="table table-bordered text-center align-middle">
    <thead class="table-secondary">
      <tr>
        <th>Image</th>
        <th>Name</th>
        <th>Price</th>
        <th>Qty</th>
        <th>Subtotal</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td><img src="<?= htmlspecialchars($product['image']) ?>" width="70" class="img-fluid rounded"></td>
        <td><?= htmlspecialchars($product['prodect_name']) ?></td>
        <td>₹<?= number_format($product['prodect_price'], 2) ?></td>
        <td><?= $qty ?></td>
        <td>₹<?= number_format($subtotal, 2) ?></td>
      </tr>
    </tbody>
  </table>

  <div class="text-end mt-4">
    <h5>Total: ₹<?= number_format($subtotal, 2) ?></h5>
    <form action="place_order_now.php" method="POST">
      <input type="hidden" name="user_id" value="<?= $user_id ?>">
      <input type="hidden" name="product_id" value="<?= $product['prodect_ID'] ?>">
      <input type="hidden" name="qty" value="<?= $qty ?>">
      <input type="hidden" name="total" value="<?= $subtotal ?>">
      <button type="submit" class="btn btn-success mt-3">Place Order</button>
    </form>
  </div>
</div>
</body>
</html>
