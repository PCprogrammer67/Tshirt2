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
} else {
    echo "User not found.";
    exit();
}

$order_sql = "SELECT o.*, p.prodect_name, p.image 
              FROM orders o
              JOIN prodect p ON o.product_id = p.prodect_ID
              WHERE o.user_id = $user_id
              ORDER BY o.order_date DESC";
$order_result = $conn->query($order_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Order History</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .order-card {
      border-radius: 10px;
      padding: 20px;
      background: white;
      box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    }
    .order-card img {
      border-radius: 8px;
    }
    .table-responsive {
      overflow-x: auto;
    }
  </style>
</head>
<body>
  <?php include 'includes/header.php'; ?>

<div class="container my-5">
  <h3 class="mb-4 text-center">🧾 My Order History</h3>

  <?php if ($order_result && $order_result->num_rows > 0) { ?>
    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead class="table-dark">
          <tr>
            <th scope="col">Image</th>
            <th scope="col">Product</th>
            <th scope="col">Qty</th>
            <th scope="col">Total</th>
            <th scope="col">Ordered On</th>
            <th scope="col">Status</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $order_result->fetch_assoc()) { ?>
            <tr>
              <td>
                <img src="<?= htmlspecialchars($row['image']) ?>" width="60" height="60" class="img-thumbnail">
              </td>
              <td><?= htmlspecialchars($row['prodect_name']) ?></td>
              <td><?= $row['quantity'] ?></td>
              <td>₹<?= number_format($row['total_price'], 2) ?></td>
              <td><?= date("d M Y, h:i A", strtotime($row['order_date'])) ?></td>
              <td>
                <span class="badge bg-<?php //btn-danger
                  echo ($row['status'] === 'Delivered') ? 'success' :  
                       (($row['status'] === 'Pending') ? 'warning text-dark' : 'secondary');
                ?>">
                  <?= $row['status'] ?>
                </span>
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  <?php } else { ?>
    <div class="alert alert-info text-center">
      <p class="mb-2">You haven't placed any orders yet.</p>
      <a href="home.php" class="btn btn-primary">🛒 Start Shopping</a>
    </div>
  <?php } ?>
</div>

 <?php include 'includes/footer.php'; ?>
</body>
</html>
