<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role']!="admin"){
    header("Location: ../login.php");
    exit();
}

include("../config/db.php");

$page = "reports";

/*==============================
CNIC SEARCH
==============================*/

$cnic = "";

$query = false;

if(isset($_GET['cnic']) && !empty($_GET['cnic']))
{



$search = mysqli_real_escape_string($conn,$_GET['search']);

$query = mysqli_query($conn,"
SELECT

users.name AS parent_name,
users.phone,
users.cnic,

hospitals.name AS hospital_name,

children.name AS child_name,
children.dob,
children.gender,
children.blood_group,
children.birth_weight,

vaccines.name AS vaccine_name,

bookings.booking_date,
bookings.status

FROM bookings

INNER JOIN children
ON bookings.child_id=children.id

INNER JOIN users
ON children.parent_id=users.id

INNER JOIN hospitals
ON bookings.hospital_id=hospitals.id

INNER JOIN vaccines
ON bookings.vaccine_id=vaccines.id

WHERE users.cnic='$search'
OR users.phone='$search'

ORDER BY bookings.booking_date DESC
");
}
?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>

Reports

</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
rel="stylesheet">

<link
rel="stylesheet"
href="style.css">

</head>

<body>

<?php include("sidebar.php"); ?>

<div class="main-content">

<div class="header">

<h2>
Vaccination Reports
</h2>


<p>Search Parent by CNIC or Phone Number</p>


</div>

<div class="card shadow mb-4">

<div class="card-body">

<form method="GET">

<div class="row">

<div class="col-md-5">
<input
type="text"
name="search"
class="form-control"
placeholder="Enter CNIC or Phone Number"
value="<?php echo isset($search) ? $search : ''; ?>"
required>

</div>

<div class="col-md-2">

<button
class="btn btn-primary w-100">

<i class="bi bi-search"></i>

Search

</button>

</div>

<div class="col-md-2">

<a
href="reports.php"
class="btn btn-secondary w-100">

Reset

</a>

</div>

</div>

</form>

</div>

</div>

<!-- ==========================
     REPORT TABLE
========================== -->

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h5 class="mb-0">

Parent Vaccination Report

</h5>

</div>

<div class="card-body">

<div class="table-responsive">

<table class="table table-bordered table-hover align-middle">

<thead class="table-light">

<tr>

<th>Parent</th>

<th>Contact</th>

<th>Hospital</th>

<th>Child</th>

<th>Gender</th>

<th>Blood Group</th>

<th>Birth Weight</th>

<th>Vaccine</th>

<th>Booking Date</th>

<th>Status</th>

</tr>

</thead>

<tbody>

<?php

if($query && mysqli_num_rows($query)>0)
{

while($row=mysqli_fetch_assoc($query))
{

?>

<tr>

<td>

<b><?php echo $row['parent_name']; ?></b>

<br>

<small class="text-muted">

CNIC :
<?php echo $row['cnic']; ?>

</small>

</td>

<td>

<?php echo $row['phone']; ?>

</td>

<td>

<?php echo $row['hospital_name']; ?>

</td>

<td>

<b>

<?php echo $row['child_name']; ?>

</b>

<br>

<small class="text-muted">

DOB :

<?php echo date("d-m-Y",strtotime($row['dob'])); ?>

</small>

</td>

<td>

<?php echo ucfirst($row['gender']); ?>

</td>

<td>

<?php echo $row['blood_group']; ?>

</td>

<td>

<?php

if($row['birth_weight']!="")
{
    echo $row['birth_weight']." Kg";
}
else
{
    echo "-";
}

?>

</td>

<td>

<?php echo $row['vaccine_name']; ?>

</td>

<td>

<?php echo date("d-m-Y",strtotime($row['booking_date'])); ?>

</td>

<td>

<?php

if($row['status']=="completed")
{

?>

<span class="badge bg-success">

Completed

</span>

<?php

}
elseif($row['status']=="pending")
{

?>

<span class="badge bg-warning text-dark">

Pending

</span>

<?php

}
else
{

echo "-";

}

?>

</td>

</tr>

<?php

}

}
else
{

?>

<tr>

<td colspan="10" class="text-center text-danger">

No Report Found

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>

</div>

</div>

<!-- ==========================
     PRINT BUTTON
========================== -->

<div class="text-end mt-4">

<button
type="button"
class="btn btn-primary no-print"
onclick="window.print()">

<i class="bi bi-printer-fill"></i>

Print Report

</button>

</div>

</div> <!-- main-content -->


<style>

/*==============================
PRINT REPORT
==============================*/

@media print{

.sidebar,
.header,
.no-print{

display:none !important;

}

.main-content{

margin:0 !important;
padding:20px !important;
width:100% !important;

}

.card{

border:none !important;
box-shadow:none !important;

}

body{

background:#fff !important;

}

table{

font-size:13px;

}

thead{

background:#f8f9fa !important;

}

}

</style>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>