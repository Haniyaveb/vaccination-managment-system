<?php
session_start();
include("../config/db.php");

$query = mysqli_query($conn,"
SELECT *
FROM hospital_requests
ORDER BY created_at DESC
");
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Hospital Requests</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2 class="mb-4 text-primary">
Hospital Registration Requests
</h2>

<div class="card shadow">

<div class="card-body">

<table class="table table-bordered table-hover">

<thead class="table-primary">

<tr>

<th>ID</th>
<th>Hospital</th>
<th>Manager</th>
<th>Email</th>
<th>Phone</th>
<th>WhatsApp</th>
<th>Status</th>
<th>Action</th>

</tr>

</thead>

<tbody>

<?php

if(mysqli_num_rows($query)>0)
{

while($row=mysqli_fetch_assoc($query))
{

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['hospital_name']; ?></td>

<td><?php echo $row['manager_name']; ?></td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['phone']; ?></td>

<td><?php echo $row['whatsapp']; ?></td>

<td>

<?php

if($row['status']=="pending")
{
    echo "<span class='badge bg-warning'>Pending</span>";
}
elseif($row['status']=="approved")
{
    echo "<span class='badge bg-success'>Approved</span>";
}
else
{
    echo "<span class='badge bg-danger'>Rejected</span>";
}

?>

</td>

<td>

<?php

if($row['status']=="pending")
{

?>

<a href="approve-hospital.php?id=<?php echo $row['id']; ?>"
class="btn btn-success btn-sm">

Approve

</a>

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

<td colspan="8" class="text-center">

No Requests Found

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

</body>

</html>
```