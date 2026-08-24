<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit();
}

include("../config/db.php");

$page = "dashboard";

$hospitals = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) AS total
FROM hospitals
"));

$vaccines = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) AS total
FROM vaccines
"));

$parents = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) AS total
FROM users
WHERE role='parent'
"));

$today = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) AS total
FROM bookings
WHERE DATE(created_at)=CURDATE()
"));

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="style.css">

</head>

<body>

<?php include("sidebar.php"); ?>   

<div class="main-content">

<div class="header">

<h2>
Welcome,
<?php echo $_SESSION['name']; ?>
👋
</h2>

<p>
Vaccination Management System Admin Dashboard
</p>

</div>

<div class="row g-4">

<div class="col-md-3">

<div class="card card-box hospital-card">

<div class="card-body text-center">

<h2>
<?php echo $hospitals['total']; ?>
</h2>

<p>
🏥 Total Hospitals
</p>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card card-box vaccine-card">

<div class="card-body text-center">

<h2>
<?php echo $vaccines['total']; ?>
</h2>

<p>
💉 Total Vaccines
</p>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card card-box parent-card">

<div class="card-body text-center">

<h2>
<?php echo $parents['total']; ?>
</h2>

<p>
👨 Parents
</p>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card card-box booking-card">

<div class="card-body text-center">

<h2>
<?php echo $today['total']; ?>
</h2>

<p>
📅 Today's Bookings
</p>

</div>

</div>

</div>

</div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>