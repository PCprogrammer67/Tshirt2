<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Stylish - T-Shirt Online Store</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <link rel="stylesheet" href="assets/style.css">
</head>

<body>
  <?php include 'includes/header.php'; ?>



  <div class="container py-5">
    <h2 class="text-center mb-4">Our T-Shirts</h2>
    <div class="row">
      <?php
      include 'includes/connection.php'; 

      $sql = "SELECT * FROM prodect WHERE is_deleted = 0";
      $result = $conn->query($sql);

      if (!$result) {
          die("SQL Error: " . $conn->error);
      }

      if ($result && $result->num_rows > 0){
      while ($row = $result->fetch_assoc()){?>
        <div class="col-sm-6 col-md-4 mb-4">
          <div class="card shadow-sm h-100">
            <img src="<?= htmlspecialchars($row['image'] ?? 'assets/default.jpg') ?>" class="card-img-top"
                style="height: 300px; object-fit: cover;" alt="T-shirt">
            <div class="card-body">
              <h5 class="card-title"><?= htmlspecialchars($row['prodect_name'] ?? 'No Name') ?></h5>   <span class="fw-bold">₹<?= number_format($row['prodect_price'] ?? 0, 2) ?></span>
              <p class="card-text text-muted mb-1">Size: <?= htmlspecialchars($row['prodect_size'] ?? 'N/A') ?></p>
              <p class="card-text"><?= htmlspecialchars($row['prodect_about'] ?? 'No Description') ?></p>
                      <div class="d-flex justify-content-between align-items-center">
   
  <a href="add_to_cart.php?id=<?= $row['prodect_ID'] ?>" class="btn btn-sm btn-success">
    <i class="bi bi-cart-plus"></i> Add to Cart
  </a>
                      <a href="buy_now_checkout.php?id=<?= $row['prodect_ID'] ?>" class="btn btn-sm btn-success">
    <i class="bi bi-cart-plus"></i> Buy Now 
  </a>
  <a href="add_remove_wishlist.php?prodect_ID=<?= $row['prodect_ID'] ?>" class="btn btn-sm btn-light ">
    <i class="bi bi-heart-fill" style="color: red"></i>
  </a>
</div></div>
          </div>
        </div>
      <?php }} ?>
    </div>
  </div>

  <?php include 'includes/footer.php'; ?>
</body>
</html>
