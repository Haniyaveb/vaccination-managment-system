<?php
session_start();
include '../config/db.php';

$page = "parents";

// if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
//     header("Location: ../authentication/login.php");
//     exit();
// }

/*==================================
DELETE PARENT
==================================*/

if(isset($_GET['delete'])){

    $id = (int)$_GET['delete'];

    $check = mysqli_query($conn,"
        SELECT id
        FROM children
        WHERE parent_id='$id'
        LIMIT 1
    ");

    if(mysqli_num_rows($check)>0){

        echo "<script>
        alert('This parent has registered children. Delete children first.');
        window.location='manage-parents.php';
        </script>";

        exit();

    }

    mysqli_query($conn,"
        DELETE FROM users
        WHERE id='$id'
        AND role='parent'
    ");

    header("Location: manage-parents.php?deleted=1");
    exit();

}


/*==================================
UPDATE PARENT
==================================*/

if(isset($_POST['update'])){

    $id      = (int)$_POST['id'];

    $name    = mysqli_real_escape_string($conn,$_POST['name']);

    $email   = mysqli_real_escape_string($conn,$_POST['email']);

    $phone   = mysqli_real_escape_string($conn,$_POST['phone']);

    $address = mysqli_real_escape_string($conn,$_POST['address']);

    $cnic    = mysqli_real_escape_string($conn,$_POST['cnic']);

    mysqli_query($conn,"
        UPDATE users
        SET

        name='$name',

        email='$email',

        phone='$phone',

        address='$address',

        cnic='$cnic'

        WHERE id='$id'

        AND role='parent'
    ");

    header("Location: manage-parents.php?updated=1");

    exit();

}


/*==================================
SEARCH
==================================*/

$search="";

if(isset($_GET['search'])){

    $search=mysqli_real_escape_string($conn,$_GET['search']);

}


/*==================================
TOTAL PARENTS
==================================*/

$totalQuery=mysqli_query($conn,"
SELECT COUNT(*) AS total
FROM users
WHERE role='parent'
");

$totalRow=mysqli_fetch_assoc($totalQuery);

$totalParents=$totalRow['total'];


/*==================================
PARENT LIST
==================================*/

$result=mysqli_query($conn,"
SELECT

id,

name,

email,

phone,

address,

cnic,

created_at

FROM users

WHERE role='parent'

AND phone LIKE '%$search%'

ORDER BY id DESC

");
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manage Parents</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

<link rel="stylesheet" href="style.css">

<style>

.content{
    margin-left:260px;
    padding:30px;
}

.search-card{
    background:#fff;
    padding:20px;
    border-radius:12px;
    box-shadow:0 2px 10px rgba(0,0,0,.08);
    margin-bottom:25px;
}

.table-card{
    background:#fff;
    padding:20px;
    border-radius:12px;
    box-shadow:0 2px 10px rgba(0,0,0,.08);
}

.stat-card{
    background:#0d6efd;
    color:#fff;
    border-radius:12px;
}

@media(max-width:992px){

.content{
    margin-left:0;
}

}

</style>

</head>

<body>

<?php include("sidebar.php"); ?>

<div class="content">

<div class="header">

<h2>Manage Parents</h2>

<p>
View, Search, Edit and Delete Registered Parents
</p>

</div>

<?php if(isset($_GET['deleted'])){ ?>

<div class="alert alert-success">

<i class="bi bi-check-circle-fill"></i>

Parent deleted successfully.

</div>

<?php } ?>

<?php if(isset($_GET['updated'])){ ?>

<div class="alert alert-primary">

<i class="bi bi-check-circle-fill"></i>

Parent updated successfully.

</div>

<?php } ?>

<div class="row mb-4">

<div class="col-md-4">

<div class="card stat-card">

<div class="card-body">

<h6>Total Parents</h6>

<h2>

<?php echo $totalParents; ?>

</h2>

</div>

</div>

</div>

</div>

<div class="search-card">

<form method="GET">

<div class="row g-2">

<div class="col-md-10">

<input
type="text"
name="search"
class="form-control"
placeholder="Search Parent by Phone Number"
value="<?php echo htmlspecialchars($search); ?>">

</div>

<div class="col-md-2 d-grid">

<button
class="btn btn-primary">

<i class="bi bi-search"></i>

Search

</button>

</div>

</div>

</form>

</div>

<div class="table-card">

<div class="table-responsive">

<table class="table table-bordered table-hover align-middle">

    <thead class="table-primary">

        <tr>

            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Address</th>
            <th>CNIC</th>
            <th>Registered Date</th>
            <th width="280">Actions</th>

        </tr>

    </thead>

    <tbody>

<?php

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){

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

<?php echo htmlspecialchars($row['phone']); ?>

</td>

<td>

<?php echo htmlspecialchars($row['address']); ?>

</td>

<td>

<?php echo htmlspecialchars($row['cnic']); ?>

</td>

<td>

<?php echo date("d M Y",strtotime($row['created_at'])); ?>

</td>

<td>

<a href="manage-children.php?parent_id=<?php echo $row['id']; ?>"
class="btn btn-info btn-sm me-1 mb-1">

<i class="bi bi-eye"></i>

Child Details

</a>

<button
class="btn btn-warning btn-sm me-1 mb-1"
data-bs-toggle="modal"
data-bs-target="#edit<?php echo $row['id']; ?>">

<i class="bi bi-pencil-square"></i>

Edit

</button>

<a
href="manage-parents.php?delete=<?php echo $row['id']; ?>"
class="btn btn-danger btn-sm mb-1"
onclick="return confirm('Are you sure you want to delete this parent?');">

<i class="bi bi-trash"></i>

Delete

</a>

</td>

</tr>

<!-- Edit Modal -->

<div
class="modal fade"
id="edit<?php echo $row['id']; ?>"
tabindex="-1">

<div class="modal-dialog">

<div class="modal-content">

<form method="POST">

<div class="modal-header">

<h5 class="modal-title">

Edit Parent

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
value="<?php echo $row['id']; ?>">

<div class="mb-3">

<label>Name</label>

<input
type="text"
name="name"
class="form-control"
value="<?php echo htmlspecialchars($row['name']); ?>"
required>

</div>

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
value="<?php echo htmlspecialchars($row['email']); ?>"
required>

</div>

<div class="mb-3">

<label>Phone</label>

<input
type="text"
name="phone"
class="form-control"
value="<?php echo htmlspecialchars($row['phone']); ?>"
required>

</div>

<div class="mb-3">

<label>Address</label>

<textarea
name="address"
class="form-control"
rows="3"
required><?php echo htmlspecialchars($row['address']); ?></textarea>

</div>

<div class="mb-3">

<label>CNIC</label>

<input
type="text"
name="cnic"
class="form-control"
value="<?php echo htmlspecialchars($row['cnic']); ?>"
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
class="btn btn-primary">

Update Parent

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

<td colspan="8" class="text-center text-danger">

No Parents Found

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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>