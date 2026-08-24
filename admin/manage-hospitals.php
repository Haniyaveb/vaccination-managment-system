<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role']!='admin'){
    header("Location: ../login.php");
    exit();
}

include("../config/db.php");

$page="hospitals";

/*==============================
ADD HOSPITAL
==============================*/

if(isset($_POST['add_hospital'])){

    $name=mysqli_real_escape_string($conn,$_POST['name']);
    $email=mysqli_real_escape_string($conn,$_POST['email']);
    $password=md5($_POST['password']);

    $check=mysqli_query($conn,"
    SELECT *
    FROM users
    WHERE email='$email'
    ");

    if(mysqli_num_rows($check)>0){

        header("Location: manage-hospitals.php?exists=1");
        exit();

    }

    mysqli_query($conn,"
    INSERT INTO users
    (name,email,password,role,status)
    VALUES
    (
    '$name',
    '$email',
    '$password',
    'hospital',
    'approved'
    )
    ");

    $user_id=mysqli_insert_id($conn);

    mysqli_query($conn,"
    INSERT INTO hospitals
    (user_id,name,address,contact,city)
    VALUES
    (
    '$user_id',
    '$name',
    '',
    '',
    ''
    )
    ");

    header("Location: manage-hospitals.php?added=1");
    exit();

}

/*==============================
UPDATE HOSPITAL
==============================*/

if(isset($_POST['update'])){

    $id=$_POST['id'];

    $name=mysqli_real_escape_string($conn,$_POST['name']);
    $email=mysqli_real_escape_string($conn,$_POST['email']);

    mysqli_query($conn,"
    UPDATE users
    SET
    name='$name',
    email='$email'
    WHERE id='$id'
    ");

    header("Location: manage-hospitals.php?updated=1");
    exit();

}

/*==============================
DELETE
==============================*/

if(isset($_GET['delete'])){

    $id=$_GET['delete'];

    mysqli_query($conn,"
    DELETE FROM users
    WHERE id='$id'
    ");

    mysqli_query($conn,"
    DELETE FROM hospitals
    WHERE user_id='$id'
    ");

    header("Location: manage-hospitals.php?deleted=1");
    exit();

}

/*==============================
SEARCH
==============================*/

$search="";

if(isset($_GET['search'])){
    $search=mysqli_real_escape_string($conn,$_GET['search']);
}

$hospitalQuery=mysqli_query($conn,"
SELECT *
FROM users
WHERE role='hospital'
AND
(
name LIKE '%$search%'
OR
email LIKE '%$search%'
)
ORDER BY id DESC
");

$totalHospitals=mysqli_num_rows($hospitalQuery);

$requestQuery=mysqli_query($conn,"
SELECT *
FROM hospital_requests
WHERE status='pending'
ORDER BY id DESC
");

echo "Pending Requests: " . mysqli_num_rows($requestQuery);

$totalRequests=mysqli_num_rows($requestQuery);

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width,initial-scale=1.0">

<title>

Manage Hospitals

</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link
rel="stylesheet"
href="style.css">

</head>

<body>

<?php include("sidebar.php"); ?>

<div class="main-content">

<div class="header">

<h2>

Manage Hospitals

</h2>

<p>

Add, approve and manage hospitals

</p>

</div>

<?php if(isset($_GET['added'])){ ?>

<div class="alert alert-success">

Hospital Added Successfully.

</div>

<?php } ?>

<?php if(isset($_GET['updated'])){ ?>

<div class="alert alert-info">

Hospital Updated Successfully.

</div>

<?php } ?>

<?php if(isset($_GET['deleted'])){ ?>

<div class="alert alert-danger">

Hospital Deleted Successfully.

</div>

<?php } ?>

<?php if(isset($_GET['exists'])){ ?>

<div class="alert alert-warning">

Email already exists.

</div>

<?php } ?>

<?php if(isset($_GET['approved'])){ ?>

<div class="alert alert-success">

Hospital Request Approved Successfully.

</div>

<?php } ?>

<?php if(isset($_GET['rejected'])){ ?>

<div class="alert alert-danger">

Hospital Request Rejected Successfully.

</div>

<?php } ?>

<div class="card shadow border-0 mb-4">

<div class="card-body">

<div class="d-flex justify-content-between align-items-center">

<h4>

Hospital Management

</h4>

<div>

<button
class="btn btn-success"
data-bs-toggle="modal"
data-bs-target="#addHospital">

<i class="bi bi-plus-circle"></i>

Add Hospital

</button>

<button
class="btn btn-warning ms-2"
data-bs-toggle="modal"
data-bs-target="#hospitalRequests">

<i class="bi bi-bell-fill"></i>

Requests

<span class="badge bg-danger">

<?php echo $totalRequests; ?>

</span>

</button>

</div>

</div>

<hr>

<div class="d-flex justify-content-between mb-3">

<h5>

Hospital List

</h5>

<form
method="GET"
class="d-flex">

<input
type="text"
name="search"
class="form-control me-2"
placeholder="Search Hospital..."
value="<?php echo $search;?>">

<button
class="btn btn-primary">

Search

</button>

</form>

</div>

<div class="table-responsive">

<table class="table table-bordered table-hover">

<thead class="table-primary">

<tr>

<th>ID</th>

<th>Name</th>

<th>Email</th>

<th>Status</th>

<th width="180">

Action

</th>

</tr>

<tbody>

<?php
if(mysqli_num_rows($hospitalQuery)>0){

while($row=mysqli_fetch_assoc($hospitalQuery)){
?>

<tr>

<td>

<?php echo $row['id']; ?>

</td>

<td>

<?php echo htmlspecialchars($row['name']); ?>

</td>

<td>

<?php echo htmlspecialchars($row['email']); ?>

</td>

<td>

<?php
if($row['status']=="approved"){
?>
<span class="badge bg-success">

Approved

</span>

<?php
}else{
?>

<span class="badge bg-warning text-dark">

Pending

</span>

<?php } ?>

</td>

<td>

<button
class="btn btn-warning btn-sm"
data-bs-toggle="modal"
data-bs-target="#edit<?php echo $row['id'];?>">

<i class="bi bi-pencil-square"></i>

Edit

</button>

<a
href="?delete=<?php echo $row['id'];?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this hospital?')">

<i class="bi bi-trash"></i>

Delete

</a>

</td>

</tr>

<!-- EDIT MODAL -->

<div
class="modal fade"
id="edit<?php echo $row['id'];?>"
tabindex="-1">

<div class="modal-dialog">

<div class="modal-content">

<form method="POST">

<div class="modal-header">

<h5>

Edit Hospital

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
name="id"
value="<?php echo $row['id'];?>">

<div class="mb-3">

<label>

Hospital Name

</label>

<input
type="text"
name="name"
class="form-control"
value="<?php echo htmlspecialchars($row['name']);?>"
required>

</div>

<div class="mb-3">

<label>

Email

</label>

<input
type="email"
name="email"
class="form-control"
value="<?php echo htmlspecialchars($row['email']);?>"
required>

</div>

</div>

<div class="modal-footer">

<button
type="button"
class="btn btn-secondary"
data-bs-dismiss="modal">

Close

</button>

<button
type="submit"
name="update"
class="btn btn-success">

Update

</button>

</div>

</form>

</div>

</div>

</div>

<?php
}

}else{
?>

<tr>

<td colspan="5" class="text-center">

No Hospitals Found

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

<!-- ADD HOSPITAL MODAL -->

<div
class="modal fade"
id="addHospital"
tabindex="-1">

<div class="modal-dialog">

<div class="modal-content">

<form method="POST">

<div class="modal-header">

<h5>

Add Hospital

</h5>

<button
type="button"
class="btn-close"
data-bs-dismiss="modal">
</button>

</div>

<div class="modal-body">

<div class="mb-3">

<label>

Hospital Name

</label>

<input
type="text"
name="name"
class="form-control"
required>

</div>

<div class="mb-3">

<label>

Email

</label>

<input
type="email"
name="email"
class="form-control"
required>

</div>

<div class="mb-3">

<label>

Password

</label>

<input
type="password"
name="password"
class="form-control"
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
name="add_hospital"
class="btn btn-success">

Add Hospital

</button>

</div>

</form>

</div>

</div>

</div>

<!-- HOSPITAL REQUESTS MODAL -->

<div class="modal fade"
id="hospitalRequests"
tabindex="-1">

<div class="modal-dialog modal-xl">

<div class="modal-content">

<div class="modal-header">

<h5>

Hospital Requests

</h5>

<button
type="button"
class="btn-close"
data-bs-dismiss="modal">
</button>

</div>

<div class="modal-body">

<div class="table-responsive">

<table class="table table-bordered table-hover">

<thead class="table-warning">

<tr>

<th>ID</th>

<th>Hospital</th>

<th>Manager</th>

<th>Email</th>

<th>Phone</th>

<th>License</th>

<th>Action</th>

</tr>

</thead>

<tbody>

<?php
$requestQuery = mysqli_query($conn,"
SELECT *
FROM hospital_requests
WHERE status='pending'
ORDER BY id DESC
");

if(mysqli_num_rows($requestQuery)>0){

while($request=mysqli_fetch_assoc($requestQuery)){

?>

<tr>

<td>

<?php echo $request['id']; ?>

</td>

<td>

<?php echo htmlspecialchars($request['hospital_name']); ?>

</td>

<td>

<?php echo htmlspecialchars($request['manager_name']); ?>

</td>

<td>

<?php echo htmlspecialchars($request['email']); ?>

</td>

<td>

<?php echo htmlspecialchars($request['phone']); ?>

</td>

<td>

<?php echo htmlspecialchars($request['license_no']); ?>

</td>

<td>

<a
href="approve-hospital.php?id=<?php echo $request['id'];?>"
class="btn btn-success btn-sm">

<i class="bi bi-check-circle"></i>

Approve

</a>

<a
href="reject-hospital.php?id=<?php echo $request['id'];?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Reject this hospital request?')">

<i class="bi bi-x-circle"></i>

Reject

</a>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td
colspan="7"
class="text-center">

No Pending Requests

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

<div class="modal-footer">

<button
type="button"
class="btn btn-secondary"
data-bs-dismiss="modal">

Close

</button>

</div>

</div>

</div>

</div>

<script 
src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

</body>

</html>