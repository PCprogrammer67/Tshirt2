<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include 'includes/connection.php';

$mail = $_SESSION['user'];
$name = $phone_no = $address = $created_at = '';

$sql = "SELECT * FROM user WHERE mail_id = '$mail'";
$result = $conn->query($sql);

if ($row = $result->fetch_assoc()) {
    $name = $row['name'];
    $phone_no = $row['phone_no'];
    $address = $row['address'];
    $created_at = $row['created_at'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1"> <!-- Important for responsiveness -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .dashboard-box {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 6px 12px rgba(0,0,0,0.1);
        }
        .profile-info label {
            font-weight: 600;
            color: #555;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="dashboard-box">
                <h3 class="text-center mb-4">👤 My Profile</h3>

                <div class="profile-info mb-3">
                    <label>Name:</label>
                    <div><?= htmlspecialchars($name) ?></div>
                </div>

                <div class="profile-info mb-3">
                    <label>Email:</label>
                    <div><?= htmlspecialchars($mail) ?></div>
                </div>

                <div class="profile-info mb-3">
                    <label>Phone No:</label>
                    <div><?= htmlspecialchars($phone_no) ?></div>
                </div>

                <div class="profile-info mb-3">
                    <label>Address:</label>
                    <div><?= nl2br(htmlspecialchars($address)) ?></div>
                </div>

                <div class="profile-info mb-4">
                    <label>Account Created:</label>
                    <div><?= date('d M Y, h:i A', strtotime($created_at)) ?></div>
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-between">
                    <a href="edit_profile.php" class="btn btn-warning w-100 w-md-auto">Edit Profile</a>
                    <a href="index.php" class="btn btn-danger w-100 w-md-auto">Logout</a>
                </div>
            </div>
        </div>
    </div>
</div>
 

 <?php include 'includes/footer.php'; ?>
</body>
</html>
