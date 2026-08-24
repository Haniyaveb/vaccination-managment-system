<?php
session_start();

$page = "vaccine_requests";

include("../config/db.php");

// ==========================
// LOGIN CHECK
// ==========================

// if(!isset($_SESSION['user_id']) || $_SESSION['role']!='admin')
// {
//     header("Location: ../login.php");
//     exit();
// }

// ==========================
// LOAD PENDING REQUESTS
// ==========================

$query = mysqli_query($conn, "
SELECT
    restock_requests.id,
    restock_requests.requested_qty,
    restock_requests.request_date,

    hospitals.name AS hospital_name,

    vaccines.name AS vaccine_name

FROM restock_requests

INNER JOIN hospitals
ON hospitals.id = restock_requests.hospital_id

INNER JOIN vaccines
ON vaccines.id = restock_requests.vaccine_id

WHERE restock_requests.status='pending'

ORDER BY restock_requests.id DESC
");
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Vaccine Restock Requests</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="style.css">

</head>

<body>

<?php include("sidebar.php"); ?>

<div class="main-content">

<div class="container py-4">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2>📦 Vaccine Restock Requests</h2>

</div>

<?php if(isset($_GET['approved'])){ ?>

<div class="alert alert-success">
Request Approved Successfully.
</div>

<?php } ?>

<?php if(isset($_GET['rejected'])){ ?>

<div class="alert alert-danger">
Request Rejected Successfully.
</div>

<?php } ?>

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h5 class="mb-0">
Pending Restock Requests
</h5>

</div>

<div class="card-body">

<div class="table-responsive">

<table class="table table-bordered table-hover align-middle">

<thead>

<tr>

<th>Hospital</th>
<th>Vaccine</th>
<th>Requested Qty</th>
<th width="180">Approved Qty</th>
<th width="220">Action</th>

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
<?php echo htmlspecialchars($row['hospital_name']); ?>
</td>

<td>
<?php echo htmlspecialchars($row['vaccine_name']); ?>
</td>

<td>
<span class="badge bg-warning text-dark">
<?php echo $row['requested_qty']; ?>
</span>
</td>

<td>

<form action="restock_request_logic.php" method="POST" class="d-flex">

<input
type="hidden"
name="request_id"
value="<?php echo $row['id']; ?>">

<input
type="number"
name="approved_qty"
class="form-control me-2"
value="<?php echo $row['requested_qty']; ?>"
min="1"
required>

</td>

<td>

<button
type="submit"
name="approve"
class="btn btn-success btn-sm me-2">

Approve

</button>

<button
type="submit"
name="reject"
class="btn btn-danger btn-sm"
onclick="return confirm('Reject this request?');">

Reject

</button>

</form>

</td>

</tr>

<?php

}

}
else
{

?>

<tr>

<td colspan="5" class="text-center">

No Pending Requests Found.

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