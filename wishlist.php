<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include 'includes/connection.php';

$user_mail = $_SESSION['user']; 

$user_sql = "SELECT user_id FROM user WHERE mail_id = '$user_mail'";
$user_result = $conn->query($user_sql);
$user_id = 0;

if ($user_result->num_rows > 0) {
    $user_row = $user_result->fetch_assoc();
    $user_id = $user_row['user_id'];
}

$sql = "SELECT p.* FROM wishlist w 
        JOIN prodect p ON w.product_id = p.prodect_ID 
        WHERE w.user_id = $user_id";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>My Wishlist</title>
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
 <style>
  img {
    max-width: 100%;
    height: auto;
  }

  .wishlist-card {
    border: 1px solid #ddd;
    border-radius: 10px;
    padding: 15px;
    margin-bottom: 20px;
    box-shadow: 0 0 10px rgba(0,0,0,0.05);
  }

  @media (max-width: 576px) {
    .wishlist-card {
      text-align: center;
    }

    .wishlist-card img {
      margin-bottom: 10px;
    }

    .wishlist-card .btn {
      width: 100%;
      margin-bottom: 8px;
    }
  }
 </style>
</head>
<body>



 
<div class="container my-5">
 <h3 class="mb-4 text-center">My Wishlist</h3>
 <?php if ($result && $result->num_rows > 0){ ?>
  <div class="row">
    <?php while ($item = $result->fetch_assoc()){ ?>
      <div class="col-md-6 col-lg-4">
        <div class="wishlist-card">
          <img src="<?= htmlspecialchars($item['image']) ?>" alt="Product Image" class="img-fluid mb-3">
          <h5><?= htmlspecialchars($item['prodect_name']) ?></h5>
          <p>Price: ₹<?= number_format($item['prodect_price'], 2) ?></p>
          <a href="add_to_cart.php?id=<?= $item['prodect_ID'] ?>" class="btn btn-sm btn-success">Add to Cart</a>
          <a href="add_remove_wishlist.php?prodect_ID=<?= $item['prodect_ID'] ?>" class="btn btn-sm btn-danger">Remove</a>
        </div>
      </div>
    <?php } ?>
  </div>
  <?php } else {?>
    <p class="text-center">Your wishlist is empty.</p>
    <div class="text-center">
      <a href="home.php" class="btn btn-primary">Continue Shopping</a>
    </div>
  <?php }?>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>
