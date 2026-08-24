<?php
include 'session.php';
$page = "record";

$query = mysqli_query($conn,"
SELECT
child_vaccinations.*,
children.name AS child_name,
vaccines.name AS vaccine_name,
users.name AS parent_name

FROM child_vaccinations

INNER JOIN children
ON child_vaccinations.child_id = children.id

INNER JOIN users
ON children.parent_id = users.id

INNER JOIN vaccines
ON child_vaccinations.vaccine_id = vaccines.id

WHERE child_vaccinations.hospital_id='".$hospital['id']."'
AND child_vaccinations.status='completed'

ORDER BY child_vaccinations.completed_date DESC
");
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Vaccination Records</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="hospital.css">

</head>

<body>

<?php include("sidebar.php"); ?>

<div class="main-content">

<div class="card shadow border-0">

<div class="card-header bg-success text-white">

<h3 class="mb-0">
📄 Completed Vaccination Records
</h3>

</div>

<div class="card-body">

<?php if(mysqli_num_rows($query)>0){ ?>

<div class="table-responsive">

<table class="table table-bordered table-hover">

<thead class="table-success">

<tr>

<th>ID</th>
<th>Parent</th>
<th>Child</th>
<th>Vaccine</th>
<th>Completed Date</th>
<th>Status</th>
<th>Remarks</th>

</tr>

</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($query)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['parent_name']; ?></td>

<td><?php echo $row['child_name']; ?></td>

<td><?php echo $row['vaccine_name']; ?></td>

<td><?php echo date("d M Y",strtotime($row['completed_date'])); ?></td>

<td>

<span class="badge bg-success">
Completed
</span>

</td>

<td>

<?php
echo !empty($row['remarks'])
? $row['remarks']
: "-";
?>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

<?php } else { ?>

<div class="alert alert-info text-center">

No Completed Vaccination Records Found.

</div>

<?php } ?>

</div>

</div>

</div>

</body>

</html>