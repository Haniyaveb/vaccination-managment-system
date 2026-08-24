<?php
session_start();
include '../config/db.php';

$page = "parents";

// if(!isset($_SESSION['role']) || $_SESSION['role']!='admin'){
//     header("Location: ../authentication/login.php");
//     exit();
// }

/*=========================
CHECK PARENT ID
=========================*/

$parent_id = isset($_GET['parent_id']) ? (int)$_GET['parent_id'] : 0;

$parent_name = "";

if($parent_id > 0){

    $parentQuery = mysqli_query($conn,"
        SELECT name
        FROM users
        WHERE id='$parent_id'
        AND role='parent'
    ");

    if(mysqli_num_rows($parentQuery)>0){

        $parent=mysqli_fetch_assoc($parentQuery);

        $parent_name=$parent['name'];

    }

}

/*=========================
SEARCH
=========================*/

$search="";

if(isset($_GET['search'])){

    $search=mysqli_real_escape_string($conn,$_GET['search']);

}


/*=========================
QUERY
=========================*/

if($parent_id>0){

    $sql="

    SELECT
    id,
    name,
    dob,
    gender,
    blood_group,
    bform,
    birth_place,
    birth_weight

    FROM children

    WHERE parent_id='$parent_id'

    ORDER BY id DESC

    ";

}else{

    $sql="

    SELECT
    c.*,
    u.name AS parent_name

    FROM children c

    JOIN users u

    ON c.parent_id=u.id

    WHERE

    c.name LIKE '%$search%'

    OR

    u.name LIKE '%$search%'

    ORDER BY c.id DESC

    ";

}

$result=mysqli_query($conn,$sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Child Details</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
rel="stylesheet">

<link rel="stylesheet" href="style.css">

<style>

.content{

margin-left:260px;
padding:30px;

}

.page-card{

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

<?php if($parent_id>0){ ?>

<h2>

Children Details

</h2>

<p>

Parent :
<strong>

<?php echo htmlspecialchars($parent_name); ?>

</strong>

</p>

<?php }else{ ?>

<h2>

Manage Children

</h2>

<p>

View All Registered Children

</p>

<?php } ?>

</div>


<div class="page-card d-flex justify-content-between align-items-center">

<div>

<?php if($parent_id>0){ ?>

<h5 class="mb-0">

Registered Children

</h5>

<?php }else{ ?>

<h5 class="mb-0">

Children List

</h5>

<?php } ?>

</div>

<div>

<?php if($parent_id>0){ ?>

<a href="manage-parents.php"
class="btn btn-primary">

<i class="bi bi-arrow-left"></i>

Back to Parents

</a>

<?php }else{ ?>

<form method="GET">

<div class="input-group">

<input
type="text"
name="search"
class="form-control"
placeholder="Search Child or Parent"
value="<?php echo htmlspecialchars($search); ?>">

<button
class="btn btn-primary">

Search

</button>

</div>

</form>

<?php } ?>

</div>

</div>

<div class="table-card">

<div class="table-responsive">

<table class="table table-bordered table-hover align-middle">

<thead class="table-primary">

<tr>

<th>ID</th>
<th>Name</th>
<th>DOB</th>
<th>Gender</th>
<th>Blood Group</th>
<th>B-Form</th>
<th>Birth Place</th>
<th>Birth Weight</th>

<?php if($parent_id==0){ ?>

<th>Parent</th>
<th>Action</th>

<?php } ?>

</tr>

</thead>

<tbody>

<?php

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo htmlspecialchars($row['name']); ?></td>

<td><?php echo date("d M Y",strtotime($row['dob'])); ?></td>

<td><?php echo ucfirst($row['gender']); ?></td>

<td><?php echo htmlspecialchars($row['blood_group']); ?></td>

<td><?php echo htmlspecialchars($row['bform']); ?></td>

<td><?php echo htmlspecialchars($row['birth_place']); ?></td>

<td><?php echo htmlspecialchars($row['birth_weight']); ?> Kg</td>

<?php if($parent_id==0){ ?>

<td><?php echo htmlspecialchars($row['parent_name']); ?></td>

<td>

<button
class="btn btn-warning btn-sm"
data-bs-toggle="modal"
data-bs-target="#edit<?php echo $row['id']; ?>">

Edit

</button>

<a
href="?delete=<?php echo $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this child?');">

Delete

</a>

</td>

<?php } ?>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="<?php echo ($parent_id==0)?10:8; ?>"
class="text-center text-danger">

No Children Found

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