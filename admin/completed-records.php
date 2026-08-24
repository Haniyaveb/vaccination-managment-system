<?php
session_start();

$page = "records";

include("../config/db.php");

$search = "";

if(isset($_GET['search']))
{
    $search = mysqli_real_escape_string($conn, $_GET['search']);
}

$query = mysqli_query($conn, "

SELECT

child_vaccinations.id,
child_vaccinations.completed_date,
child_vaccinations.remarks,
child_vaccinations.status,

children.name AS child_name,

users.name AS parent_name,
users.cnic,

vaccines.name AS vaccine_name,

hospitals.name AS hospital_name

FROM child_vaccinations

INNER JOIN children
ON child_vaccinations.child_id = children.id

INNER JOIN users
ON children.parent_id = users.id

INNER JOIN vaccines
ON child_vaccinations.vaccine_id = vaccines.id

INNER JOIN hospitals
ON child_vaccinations.hospital_id = hospitals.id

WHERE

child_vaccinations.status='completed'

AND
(
users.cnic LIKE '%$search%'
OR users.name LIKE '%$search%'
OR children.name LIKE '%$search%'
)

ORDER BY child_vaccinations.completed_date DESC

");

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Completed Vaccination Records</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="style.css">

</head>

<body>

<?php include("sidebar.php"); ?>

<div class="main-content">

<div class="container py-4">

<div class="card shadow">

<div class="card-header bg-success text-white">

<div class="row align-items-center">

<div class="col-md-8">

<h4 class="mb-0">
📄 Completed Vaccination Records
</h4>

</div>

<div class="col-md-4">

<form method="GET">

<input
type="text"
name="search"
class="form-control"
placeholder="Search by CNIC / Parent / Child"
value="<?php echo $search; ?>">

</form>

</div>

</div>

</div>

<div class="card-body">

<div class="table-responsive">

<table class="table table-bordered table-hover align-middle">

<thead class="table-success">

<tr>

<th>ID</th>
<th>Parent</th>
<th>CNIC</th>
<th>Child</th>
<th>Vaccine</th>
<th>Hospital</th>
<th>Completed Date</th>
<th>Status</th>
<th>Remarks</th>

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

<td>
<?php echo $row['cnic']; ?>
</td>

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
<?php echo date("d-m-Y", strtotime($row['completed_date'])); ?>
</td>

<td>

<span class="badge bg-success">
Completed
</span>

</td>

<td>

<?php

if(!empty($row['remarks']))
{
    echo $row['remarks'];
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

<td colspan="9" class="text-center text-danger">

No Completed Vaccination Records Found.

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