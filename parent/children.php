<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: ../login.php");
    exit();
}

$parent_id = $_SESSION['user_id'];

/* Total Children */

$totalChildren = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) AS total
FROM children
WHERE parent_id='$parent_id'
"));

/* Completed Vaccinations */

$completed = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) AS total
FROM child_vaccinations cv
JOIN children c
ON cv.child_id=c.id
WHERE c.parent_id='$parent_id'
AND cv.status='completed'
"));

/* Upcoming Vaccinations */

$upcoming = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) AS total
FROM child_vaccinations cv
JOIN children c
ON cv.child_id=c.id
WHERE c.parent_id='$parent_id'
AND cv.status='pending'
"));

/* Child List */

$children = mysqli_query($conn,"
SELECT *
FROM children
WHERE parent_id='$parent_id'
ORDER BY id DESC
");
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');


*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:#f4f7fc;
    overflow-x:hidden;
}
.sidebar{
    position:fixed;
    top:0;
    left:0;
    width:260px;
    height:100vh;
    background:#0d6efd;
    padding:25px 20px;
    /* overflow-y:auto; */
    z-index:1000;
    box-shadow:5px 0 20px rgba(0,0,0,.1);
}


.sidebar h2{

    color:#fff;
    text-align:center;
    margin-bottom:30px;
    font-size:28px;
    font-weight:700;

}

.sidebar a{

    display:block;

    color:#fff;

    text-decoration:none;

    padding:15px 20px;

    margin-bottom:5px;

    border-radius:12px;

    transition:.3s;

    font-weight:500;

}

.sidebar a:hover{

    background:#fff;

    color:#0d6efd;

    padding-left:28px;

}
/* Header */

.page-header{
    background:linear-gradient(135deg,#0d6efd,#4ea5ff);
    color:#fff;
    padding:40px;
    border-radius:25px;
    margin-top:30px;
    box-shadow:0 15px 35px rgba(13,110,253,.25);
}

.page-header h1{
    font-size:35px;
    font-weight:700;
}

.page-header p{
    opacity:.9;
    margin-top:10px;
}
.main-container{
    margin-left:260px;
    padding:30px;
    width:auto;
    max-width:calc(100% - 260px);
}

/* Cards */

.dashboard-card{
    background:#fff;
    border-radius:20px;
    padding:30px;
    
    
    transition:.35s;
    box-shadow:0 10px 25px rgba(0,0,0,.08);
    height:100%;
}

.dashboard-card:hover{
    transform:translateY(-8px);
    box-shadow:0 20px 40px rgba(13,110,253,.15);
}

.dashboard-card i{
    font-size:42px;
    color:#0d6efd;
}

.dashboard-card h2{
    margin-top:15px;
    font-size:35px;
    font-weight:700;
    color:#0d6efd;
}

.dashboard-card p{
    margin-top:8px;
    color:#666;
}

/* Table */

.table-card{
    background:#fff;
    border-radius:20px;
    padding:30px;
    margin-top:35px;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
}

.table{
    margin-top:20px;
}

.table thead th{
    background:#0d6efd;
    color:#fff;
    border:none;
    text-align:center;
    padding:18px;
}

.table tbody td{
    vertical-align:middle;
    text-align:center;
    padding:18px;
}

.table tbody tr:hover{
    background:#f8fbff;
}

/* Avatar */

.child-avatar{
    width:55px;
    height:55px;
    background:linear-gradient(135deg,#0d6efd,#4ea5ff);
    color:white;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:20px;
    font-weight:700;
    margin:auto;
}

/* Gender */

.status{
    padding:8px 18px;
    border-radius:25px;
    color:#fff;
    font-size:13px;
    font-weight:600;
}

.male{
    background:#0d6efd;
}

.female{
    background:#e83e8c;
}

/* Buttons */

.btn-success,
.btn-primary,
.btn-danger{
    border-radius:10px;
    padding:8px 12px;
    margin:2px;
}

.btn-success:hover,
.btn-primary:hover,
.btn-danger:hover{
    transform:scale(1.05);
}

/* Activity */

.activity-box{
    background:#fff;
    padding:30px;
    border-radius:20px;
    margin-top:35px;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
}

.activity-item{
    background:#f8fbff;
    border-left:5px solid #0d6efd;
    padding:18px;
    border-radius:12px;
    margin-bottom:15px;
}

/* Footer */

.footer{
    text-align:center;
    color:#777;
    padding:25px;
    margin-top:40px;
}

/* Add Child Button */

.page-header .btn{
    padding:14px 28px;
    border-radius:50px;
    font-weight:600;
    transition:.3s;
}

.page-header .btn:hover{
    transform:translateY(-3px);
}
.row{
    --bs-gutter-x:1.5rem;
    margin-left:0;
    margin-right:0;
}
/* Responsive */

@media(max-width:768px){
   .sidebar{
        position:relative;
        width:100%;
        height:auto;
    }

    .container{
        margin-left:0;
        width:100%;
        padding:15px;
    }
.page-header{
    text-align:center;
}

.page-header .text-end{
    text-align:center!important;
    margin-top:20px;
}

.dashboard-card{
    margin-bottom:20px;
}

.table-card{
    padding:20px;
}

}
</style>



<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Child Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body>
    <div class="sidebar">

<h2>Parent</h2>

<a href="../index.php">Home</a>
<a href="dashboard.php">Dashboard</a>
<a href="add-child.php">Add Child</a>
<a href="child-list.php">Child List</a>
<a href="book-hospital.php">Book Hospital</a>
<a href="reports.php">Reports</a>
<a href="profile.php">Profile</a>
<a href="../authentication/logout.php">Logout</a>

</div>

<div class="main-container">

<!-- Header -->

<div class="page-header">

<div class="row align-items-center">

<div class="col-md-8">

<h1>

<i class="bi bi-people-fill"></i>

Child Management

</h1>

<p>

Manage your children's records and vaccination schedule.

</p>

</div>

<div class="col-md-4 text-end">

<a href="add-child.php"
class="btn btn-light btn-lg rounded-pill">

<i class="bi bi-plus-circle"></i>

Add Child

</a>

</div>

</div>

</div>

<!-- Statistics -->

<div class="row mt-4">

<div class="col-md-4 mb-4">

<div class="dashboard-card text-center">

<i class="bi bi-person-fill"></i>

<h2>

<?php echo $totalChildren['total']; ?>

</h2>

<p>Total Registered Children</p>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="dashboard-card text-center">

<i class="bi bi-shield-check"></i>

<h2>

<?php echo $completed['total']; ?>

</h2>

<p>Completed Vaccinations</p>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="dashboard-card text-center">

<i class="bi bi-bell-fill"></i>

<h2>

<?php echo $upcoming['total']; ?>

</h2>

<p>Upcoming Vaccinations</p>

</div>

</div>

</div>

<!-- Child Table -->

<div class="table-card">

<h3 class="mb-4 text-primary">

<i class="bi bi-table"></i>

Child List

</h3>

<div class="table-responsive">

<table class="table table-hover text-center">

<thead>

<tr>

<th>Photo</th>

<th>Name</th>

<th>Gender</th>

<th>Date of Birth</th>

<th>Status</th>

<th>Action</th>

</tr>

</thead>

<tbody>

<?php

if(mysqli_num_rows($children)>0)
{

while($row=mysqli_fetch_assoc($children))
{

?>

<tr>

<td>

<?php

if(!empty($row['photo']))
{

?>

<img
src="../uploads/<?php echo $row['photo'];?>"
width="55"
height="55"
style="border-radius:50%;object-fit:cover;">

<?php

}
else
{

?>

<div class="child-avatar">

<?php echo strtoupper(substr($row['name'],0,1));?>

</div>

<?php } ?>

</td>

<td>

<?php echo $row['name'];?>

</td>

<td>

<?php

if($row['gender']=="male")
{
echo "<span class='status male'>Male</span>";
}
elseif($row['gender']=="female")
{
echo "<span class='status female'>Female</span>";
}
else
{
echo "<span class='badge bg-secondary'>Other</span>";
}

?>

</td>

<td>

<?php echo date("d M Y",strtotime($row['dob']));?>

</td>

<td>

<span class="badge bg-success">

Active

</span>

</td>

<td>

<a href="view-child.php?id=<?php echo $row['id']; ?>"
class="btn-view">
    <i class="bi bi-eye-fill"></i>
    View Profile
</a>

<a href="edit-child.php?id=<?php echo $row['id']; ?>"
class="btn btn-warning btn-sm">
    <i class="bi bi-pencil-square"></i> Edit
</a>

<a
href="delete-child.php?id=<?php echo $row['id'];?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this child?')">

<i class="bi bi-trash-fill"></i>

</a>

</td>

</tr>

<?php

}

}
else
{

?>

<tr>

<td colspan="6">

No Child Found

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>

</div>

<!-- Recent Activity -->

<div class="activity-box">

<h3 class="text-primary mb-4">

<i class="bi bi-clock-history"></i>

Recent Vaccinations

</h3>

<?php

$activity = mysqli_query($conn,"
SELECT
c.name,
v.name AS vaccine_name,
cv.completed_date
FROM child_vaccinations cv
JOIN children c
ON cv.child_id=c.id
JOIN vaccines v
ON cv.vaccine_id=v.id
WHERE
c.parent_id='$parent_id'
AND cv.status='completed'
ORDER BY cv.completed_date DESC
LIMIT 5
");

if(mysqli_num_rows($activity)>0)
{

while($a=mysqli_fetch_assoc($activity))
{

?>

<div class="activity-item">

✅

<strong>

<?php echo $a['name']; ?>

</strong>

completed

<strong>

<?php echo $a['vaccine_name']; ?>

</strong>

vaccination

<br>

<small class="text-muted">

<?php echo date("d M Y",strtotime($a['completed_date']));?>

</small>

</div>

<?php

}

}
else
{

?>

<div class="activity-item">

No recent vaccination activity found.

</div>

<?php

}

?>

</div>

<!-- Footer -->

<div class="footer">

© 2026 Vaccination Management System | Parent Dashboard

</div>

</div>

</body>