<?php
session_start();
include '../config/db.php';

if(!isset($_SESSION['role']) || $_SESSION['role']!='admin'){
    header("Location: ../login.php");
    exit();
}

if(!isset($_GET['id'])){
    header("Location: manage-parents.php");
    exit();
}

$id = (int)$_GET['id'];

$query = mysqli_query($conn,"
SELECT *
FROM users
WHERE id='$id'
AND role='parent'
");

if(mysqli_num_rows($query)==0){
    die("Parent not found");
}

$parent = mysqli_fetch_assoc($query);

$totalChildren = mysqli_query($conn,"
SELECT COUNT(*) as total
FROM children
WHERE parent_id='$id'
");

$children = mysqli_fetch_assoc($totalChildren);
?>

<!DOCTYPE html>
<html>
<head>

<title>Parent Details</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container py-5">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h3>👨‍👩‍👧 Parent Details</h3>

</div>

<div class="card-body">

<table class="table">

<tr>
<th>Name</th>
<td><?php echo $parent['name']; ?></td>
</tr>

<tr>
<th>Email</th>
<td><?php echo $parent['email']; ?></td>
</tr>

<tr>
<th>Phone</th>
<td><?php echo $parent['phone']; ?></td>
</tr>

<!-- <tr>
<th>Address</th>
<td><?php echo $parent['address']; ?></td>
</tr> -->

<tr>
<th>Total Children</th>
<td><?php echo $children['total']; ?></td>
</tr>

<tr>
<th>Registered</th>
<td><?php echo date("d M Y",strtotime($parent['created_at'])); ?></td>
</tr>

</table>

<a href="manage-parents.php"
class="btn btn-secondary">

← Back

</a>

</div>

</div>

</div>

</body>
</html>