<?php
session_start();
include 'includes/connection.php';

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

$user_mail = $_SESSION['user'];

$getUser = $conn->query("SELECT user_id FROM user WHERE mail_id = '$user_mail'");
if ($getUser->num_rows === 0) {
    die("User not found");
}
$row = $getUser->fetch_assoc();
$user_id = $row['user_id'];

if (isset($_GET['remove'])) {
    $removeId = intval($_GET['remove']);
    $conn->query("DELETE FROM cart WHERE user_id = '$user_id' AND prodect_ID = '$removeId'");
    header("Location: cart.php");
    exit();
}

$sql = "SELECT c.qty, p.prodect_name, p.prodect_price, p.image as prodect_img, p.prodect_id
        FROM cart c
        JOIN prodect p ON c.prodect_ID = p.prodect_id
        WHERE c.user_id = '$user_id'";

$result = $conn->query($sql);
$total = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Your Cart</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    img.cart-img {
        width: 60px;
        height: 60px;
        object-fit: cover;
    }
    @media (max-width: 576px) {
        .btn {
            margin-bottom: 5px;
            width: 100%;
        }
    }
  </style>
</head>
<body class="bg-light">
    
<div class="container mt-4">
  <h2 class="mb-4 text-center">🛒 Your Shopping Cart</h2>

  <?php if ($result->num_rows === 0): ?>
    <div class="alert alert-info text-center">Your cart is empty!</div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-bordered align-middle text-center">
        <thead class="table-light">
          <tr>
            <th>Image</th>
            <th>Product</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Total</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $result->fetch_assoc()): 
            $subtotal = $row['prodect_price'] * $row['qty'];
            $total += $subtotal;
          ?>
          <tr>
            <td><img src="<?= htmlspecialchars($row['prodect_img']) ?>" class="cart-img rounded" alt="Product"></td>
            <td><?= htmlspecialchars($row['prodect_name']) ?></td>
            <td>₹<?= number_format($row['prodect_price'], 2) ?></td>
            <td><?= $row['qty'] ?></td>
            <td>₹<?= number_format($subtotal, 2) ?></td>
            <td>
              <a href="cart.php?remove=<?= $row['prodect_id'] ?>" class="btn btn-sm btn-danger">Remove</a>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>

    <div class="text-end mb-3">
      <h4>Total: ₹<?= number_format($total, 2) ?></h4>
    </div>

    <div class="d-flex flex-column flex-sm-row justify-content-between gap-2">
      <a href="checkout.php" class="btn btn-success">Proceed to Checkout</a>
      <a href="home.php" class="btn btn-secondary">Continue Shopping</a>
    </div>
  <?php endif; ?>
</div>

 

 <?php include 'includes/footer.php'; ?>

</body>
</html>
