<?php
session_start();

$page = "bookings";

include("../config/db.php");

$search = "";

if(isset($_GET['search']))
{
    $search = mysqli_real_escape_string($conn,$_GET['search']);
}

$query = mysqli_query($conn,"
SELECT

bookings.id,
bookings.booking_date,
bookings.status,

children.name AS child_name,

users.name AS parent_name,
users.cnic,

vaccines.name AS vaccine_name,

hospitals.name AS hospital_name

FROM bookings

INNER JOIN children
ON bookings.child_id = children.id

INNER JOIN users
ON children.parent_id = users.id

INNER JOIN vaccines
ON bookings.vaccine_id = vaccines.id

INNER JOIN hospitals
ON bookings.hospital_id = hospitals.id

WHERE

(bookings.status='pending'
OR bookings.status='approved')

AND
(
users.cnic LIKE '%$search%'
OR users.name LIKE '%$search%'
OR children.name LIKE '%$search%'
)

ORDER BY bookings.booking_date DESC

");

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Bookings</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="style.css">

</head>

<body>

<?php include("sidebar.php"); ?>

<div class="main-content">

<div class="container py-4">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2>📋 All Bookings</h2>

</div>

<div class="card shadow">

<div class="card-header bg-primary text-white">

<div class="row">

<div class="col-md-8">

<h5 class="mb-0">
All Booking Records
</h5>

</div>

<div class="col-md-4">

<form method="GET">

<input
type="text"
name="search"
class="form-control"
placeholder="Search by Parent Name  / Child"
value="<?php echo $search; ?>">

</form>

</div>

</div>

</div>

<div class="card-body">

<div class="table-responsive">

<table class="table table-bordered table-hover align-middle">

<thead class="table-light">

<tr>

<th>ID</th>
<th>Parent</th>
<!-- <th>CNIC</th> -->
<th>Child</th>
<th>Vaccine</th>
<th>Hospital</th>
<th>Booking Date</th>
<th>Status</th>

</tr>

</thead>

<tbody>

<?php

if(mysqli_num_rows($query) > 0)
{

while($row = mysqli_fetch_assoc($query))
{

?>

<tr>

<td>
<?php echo $row['id']; ?>
</td>

<td>
<?php echo $row['parent_name']; ?>
</td>

<!-- <td>
<?php echo $row['cnic']; ?>
</td> -->

<td>
<?php echo $row['child_name']; ?>
</td>

<td>
<?php echo $row['vaccine_name']; ?>
</td>

<td>
<?php echo $row['hospital_name']; ?>
</td>

<td>
<?php echo date("d-m-Y", strtotime($row['booking_date'])); ?>
</td>

<td>

<?php

if($row['status']=="pending")
{
?>

<span class="badge bg-warning text-dark">
Pending
</span>

<?php
}
elseif($row['status']=="approved")
{
?>

<span class="badge bg-primary">
Approved
</span>

<?php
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

<td colspan="8" class="text-center text-danger">

No Booking Found.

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

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>