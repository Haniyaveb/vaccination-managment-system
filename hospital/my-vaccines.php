<?php
include("session.php");
$page = "vaccines";

/* ==========================
   REQUEST STOCK
========================== */

if(isset($_POST['request_stock']))
{

    $vaccine_id = (int)$_POST['vaccine_id'];
    $quantity   = (int)$_POST['quantity'];

    if($quantity > 0)
    {

        $check = mysqli_query($conn,"
        SELECT *
        FROM restock_requests
        WHERE hospital_id='$hospital_id'
        AND vaccine_id='$vaccine_id'
        AND status='pending'
        ");

        if(mysqli_num_rows($check)==0)
        {

            mysqli_query($conn,"
            INSERT INTO restock_requests
            (
                hospital_id,
                vaccine_id,
                requested_qty,
                approved_qty,
                status
            )
            VALUES
            (
                '$hospital_id',
                '$vaccine_id',
                '$quantity',
                '0',
                'pending'
            )
            ");

            header("Location: my-vaccines.php?success=1");
            exit();

        }

    }

}


/* ==========================
   ALL VACCINES
========================== */

$query = mysqli_query($conn,"
SELECT

vaccines.id,
vaccines.name,
vaccines.dose,
vaccines.age,

IFNULL(hospital_vaccines.quantity,0) AS quantity

FROM vaccines

LEFT JOIN hospital_vaccines

ON vaccines.id = hospital_vaccines.vaccine_id

AND hospital_vaccines.hospital_id='$hospital_id'

ORDER BY vaccines.id ASC

");
?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>
My Vaccines
</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="hospital.css">

</head>

<body>

<?php include("sidebar.php"); ?>

<div class="main-content">

<div class="top-header">

<h2>

💉 My Vaccines

</h2>

<p class="text-muted">

View Available Vaccines & Request Stock

</p>

</div>

<?php
if(isset($_GET['success'])){
?>

<div class="alert alert-success">

Stock Request Sent Successfully.

</div>

<?php
}
?>

<div class="card shadow">

<div class="card-body">

<table class="table table-hover align-middle">

<thead class="table-primary">

<tr>

<th>Vaccine</th>

<th>Dose</th>

<th>Age</th>

<th>Stock</th>

<th width="180">

Action

</th>

</tr>

</thead>

<tbody>

<?php

if(mysqli_num_rows($query)>0)
{

while($row=mysqli_fetch_assoc($query))
{

$request=mysqli_query($conn,"
SELECT *
FROM restock_requests
WHERE hospital_id='$hospital_id'
AND vaccine_id='".$row['id']."'
AND status='pending'
");

?>

<tr>

<td>

<?php echo $row['name']; ?>

</td>

<td>

<?php echo $row['dose']; ?>

</td>

<td>

<?php echo $row['age']; ?> Months

</td>

<td>

<?php

if($row['quantity']>0)
{

?>

<span class="badge bg-success">

<?php echo $row['quantity']; ?>

Available

</span>

<?php

}
else
{

?>

<span class="badge bg-danger">

Out of Stock

</span>

<?php

}

?>

</td>

<td>

<?php

if(mysqli_num_rows($request)>0)
{

?>

<button
class="btn btn-warning btn-sm"
disabled>

Pending Request

</button>

<?php

}
else
{

?>

<button
class="btn btn-primary btn-sm"
data-bs-toggle="modal"
data-bs-target="#request<?php echo $row['id']; ?>">

Request Stock

</button>

<?php

}

?>

</td>

</tr>

<!-- REQUEST MODAL -->

<div
class="modal fade"
id="request<?php echo $row['id']; ?>"
tabindex="-1">

<div class="modal-dialog">

<div class="modal-content">

<form method="POST">

<div class="modal-header">

<h5 class="modal-title">

Request Stock

</h5>

<button
type="button"
class="btn-close"
data-bs-dismiss="modal">

</button>

</div>

<div class="modal-body">

<input
type="hidden"
name="vaccine_id"
value="<?php echo $row['id']; ?>">

<div class="mb-3">

<label class="form-label">

Vaccine Name

</label>

<input
type="text"
class="form-control"
value="<?php echo $row['name']; ?>"
readonly>

</div>

<div class="mb-3">

<label class="form-label">

Quantity Required

</label>

<input
type="number"
name="quantity"
class="form-control"
min="1"
required>

</div>

</div>

<div class="modal-footer">

<button
type="button"
class="btn btn-secondary"
data-bs-dismiss="modal">

Cancel

</button>

<button
type="submit"
name="request_stock"
class="btn btn-primary">

Send Request

</button>

</div>

</form>

</div>

</div>

</div>

<?php

}

}
else
{

?>

<tr>

<td colspan="5" class="text-center">

No Vaccines Found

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

<!-- PROFILE MODAL -->

<div class="modal fade" id="profileModal" tabindex="-1">

<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">

<div class="modal-content profile-modal">

<div class="modal-header">

<h5 class="modal-title">

Hospital Profile

</h5>

<button
type="button"
class="btn-close"
data-bs-dismiss="modal">

</button>

</div>

<div class="modal-body">

<div class="text-center">

<div class="profile-avatar">

🏥

</div>

<h4 class="mt-3">

<?php echo $hospital['name']; ?>

</h4>

<span class="badge bg-success">

Active Hospital

</span>

</div>

<div class="profile-info mt-4">

<div class="info-item">

<strong>📧 Email</strong>

<p>

<?php echo $user['email']; ?>

</p>

</div>

<div class="info-item">

<strong>📱 Phone</strong>

<p>

<?php
echo !empty($hospital['contact'])
? $hospital['contact']
: 'Not Added';
?>

</p>

</div>

<div class="info-item">

<strong>🌍 City</strong>

<p>

<?php
echo !empty($hospital['city'])
? $hospital['city']
: 'Not Added';
?>

</p>

</div>

<div class="info-item">

<strong>📍 Address</strong>

<p>

<?php
echo !empty($hospital['address'])
? $hospital['address']
: 'Not Added';
?>

</p>

</div>

</div>

</div>

<div class="modal-footer">

<a
href="edit_profile.php"
class="btn btn-primary">

✏️ Edit Profile

</a>

<a
href="change_password.php"
class="btn btn-outline-dark">

🔑 Change Password

</a>

</div>

</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>