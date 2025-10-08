<?php
include 'includes/connection.php';

function validate($data) {
  $data = trim($data);
  $data = stripslashes($data);
  return htmlspecialchars($data);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = validate($_POST['name']);
  $password = validate($_POST['password']);
  $phone = validate($_POST['phone_no']);
  $mail = validate($_POST['mail_id']);
  $address = validate($_POST['address']);
  
  $check_sql = "SELECT * FROM user WHERE phone_no = '$phone' OR mail_id ='$mail'";
  $check_result = $conn->query($check_sql);

  if ($check_result->num_rows > 0) {
    echo "<script>alert('Phone number or mail ID already exists!');</script>";
    echo "<script>window.location.href='register.php';</script>";
  } else {
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO user (name, password, phone_no, mail_id, address) 
            VALUES ('$name', '$hashedPassword', '$phone', '$mail', '$address')";

    if ($conn->query($sql) === TRUE) {
      echo "<script>alert('Account created successfully!'); window.location.href='index.php';</script>";
    } else {
      echo "<script>alert('Database Error: " . $conn->error . "');</script>";
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Create Account</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <style>
    body {
      background: linear-gradient(to right, #e3f2fd, #fff3e0);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .signup-container {
      background: #ffffff;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 0 25px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 500px;
    }

    .signup-container h2 {
      text-align: center;
      margin-bottom: 25px;
      font-weight: 600;
    }

    .form-label {
      font-weight: 500;
    }

    .btn {
      width: 100%;
    }

    @media (max-width: 576px) {
      .signup-container {
        padding: 20px;
      }
    }
  </style>
</head>
<body>

<div class="signup-container">
  <h2>Create Account</h2>
  <form method="POST" action="">
    <div class="mb-3">
      <label class="form-label">Full Name</label>
      <input type="text" name="name" class="form-control" required />
    </div>
    <div class="mb-3">
      <label class="form-label">Password</label>
      <input type="password" name="password" class="form-control" required />
    </div>
    <div class="mb-3">
      <label class="form-label">Phone Number</label>
      <input type="text" name="phone_no" class="form-control" required />
    </div>
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" name="mail_id" class="form-control" required />
    </div>
    <div class="mb-3">
      <label class="form-label">Address</label>
      <textarea name="address" class="form-control" rows="3" required></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Create Account</button>
  </form>
  <div class="text-center mt-3">
    <a href="index.php" class="text-decoration-none">Already have an account? Login</a>
  </div>
</div>

</body>
</html>
