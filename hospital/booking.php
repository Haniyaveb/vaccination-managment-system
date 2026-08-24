<?php
include 'session.php';
$page = "booking";

$query = mysqli_query($conn,"
SELECT
bookings.*,
children.name AS child_name,
users.name AS parent_name,
vaccines.name AS vaccine_name
FROM bookings
INNER JOIN children
ON bookings.child_id=children.id
INNER JOIN users
ON children.parent_id=users.id
INNER JOIN vaccines
ON bookings.vaccine_id=vaccines.id
WHERE bookings.hospital_id='".$hospital['id']."'
AND (bookings.status='pending'
OR bookings.status='approved')
ORDER BY bookings.booking_date ASC
");
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Booking Records</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="hospital.css">

</head>

<body>

<?php include("sidebar.php"); ?>

<div class="main-content">

<div class="card shadow border-0">

<div class="card-header bg-primary text-white">

<h3 class="mb-0">
📋 Booking Records
</h3>

</div>

<div class="card-body">

<?php
if(mysqli_num_rows($query)>0)
{
?>

<div class="table-responsive">

<table class="table table-bordered table-hover align-middle">

<thead class="table-primary">

<tr>

<th>ID</th>

<th>Parent</th>

<th>Child</th>

<th>Vaccine</th>

<th>Date</th>

<th>Status</th>

<th width="130">
Action
</th>

</tr>

</thead>

<tbody>

<?php
while($row=mysqli_fetch_assoc($query))
{
?>

<tr>

<td>
<?php echo $row['id']; ?>
</td>

<td>
<?php echo $row['parent_name']; ?>
</td>

<td>
<?php echo $row['child_name']; ?>
</td>

<td>
<?php echo $row['vaccine_name']; ?>
</td>

<td>
<?php echo date("d M Y",strtotime($row['booking_date'])); ?>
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
else
{
?>
<span class="badge bg-info">
Approved
</span>
<?php
}
?>

</td>

<td>

<a
href="complete_booking.php?id=<?php echo $row['id']; ?>"
class="btn btn-success btn-sm"
onclick="return confirm('Mark this vaccination as Completed?');">

Complete

</a>

</td>

</tr>

<?php
}
?>

</tbody>

</table>

</div>

<?php
}
else
{
?>

<div class="alert alert-info text-center">

No Booking Found.

</div>

<?php
}
?>

</div>

</div>

</div>

</body>

</html>