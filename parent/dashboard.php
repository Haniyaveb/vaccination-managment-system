<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'parent') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
//

// Total Children
$totalChildren = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) AS total
FROM children
WHERE parent_id='$user_id'
"));

// Total Bookings
$totalBookings = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) AS total
FROM bookings
JOIN children
ON bookings.child_id=children.id
WHERE children.parent_id='$user_id'
"));

// Completed Vaccinations
$totalCompleted = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) AS total
FROM child_vaccinations
JOIN children
ON child_vaccinations.child_id=children.id
WHERE children.parent_id='$user_id'
AND child_vaccinations.status='completed'
"));

// Upcoming Vaccines
$totalUpcoming = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) AS total
FROM bookings
JOIN children
ON bookings.child_id=children.id
WHERE children.parent_id='$user_id'
AND bookings.status='pending'
"));

// Upcoming Schedule
$upcoming = mysqli_query($conn,"
SELECT
children.name AS child_name,
vaccines.name AS vaccine_name,
bookings.booking_date,
bookings.status

FROM bookings

JOIN children
ON bookings.child_id=children.id

JOIN vaccines
ON bookings.vaccine_id=vaccines.id

WHERE children.parent_id='$user_id'

ORDER BY bookings.booking_date ASC
LIMIT 5
");


?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Parent Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f7fc;
    font-family:Poppins,sans-serif;
}

.dashboard-wrapper{
    display:flex;
    min-height:100vh;
}

/* Sidebar */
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
/* Main */

.main-content{
    flex:1;
      margin-left:260px;
    padding:30px;
    /* width:auto; */
    /* max-width:calc(100% - 260px); */
}

.main-content h1{
    color:#0d6efd;
    font-weight:bold;
    margin-bottom:30px;
}
.container{
      margin-left:260px;
    padding:30px;
    width:auto;
    max-width:calc(100% - 260px);
    margin-bottom:70px;
}

/* Cards */

.stats-row{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
}

.stat-card{
    color:#fff;
    border-radius:15px;
    padding:25px;
    box-shadow:0 10px 20px rgba(0,0,0,.1);
}

.stat-card h4{
    font-size:18px;
}

.stat-card h2{
    font-size:35px;
    font-weight:bold;
}

.blue{background:#0d6efd;}
.green{background:#198754;}
.yellow{background:#ffc107;color:#222;}
.red{background:#dc3545;}

/* Table */

.schedule-table{
    margin-bottom:95px;
    background:#fff;
    border-radius:15px;
    padding:25px;
    box-shadow:0 10px 20px rgba(0,0,0,.08);
}

.table th{
    background:#0d6efd;
    color:#fff;
    text-align:center;
}

.table td{
    text-align:center;
    vertical-align:middle;
}

/* Footer */

.footer{
    text-align:center;
    color:#777;
    padding:25px;
    margin-top:40px;
}

@media(max-width:768px){

.dashboard-wrapper{
    flex-direction:column;
}

.sidebar{
    width:100%;
}

.stats-row{
    grid-template-columns:1fr;
}

}

</style>

</head>

<body>

<div class="dashboard-wrapper">

<div class="sidebar">
<!-- 
<div class="parent-name">

        <h5>
            <?php echo strtoupper($parent_name); ?>
        </h5>

    </div> -->

<a href="../index.php">Home</a>
<a href="dashboard.php">Dashboard</a>
<a href="add-child.php">Add Child</a>
<a href="child-list.php">Child List</a>
<a href="book-hospital.php">Book Hospital</a>
<a href="reports.php">Reports</a>
<a href="profile.php">Profile</a>
<a href="../authentication/logout.php">Logout</a>

</div>

<div class="main-content">

<h1>Parent Dashboard</h1>

<div class="stats-row">

<div class="stat-card blue">
<h4>Total Children</h4>
<h2><?php echo $totalChildren['total']; ?></h2>
</div>

<div class="stat-card yellow">
<h4>Upcoming Vaccines</h4>
<h2><?php echo $totalUpcoming['total']; ?></h2>
</div>

<div class="stat-card green">
<h4>Completed</h4>
<h2><?php echo $totalCompleted['total']; ?></h2>
</div>

<div class="stat-card red">
<h4>Bookings</h4>
<h2><?php echo $totalBookings['total']; ?></h2>
</div>

</div>

</div>

</div>

<div class="container">

<div class="schedule-table">

<h4>Upcoming Vaccination Schedule</h4>

<table class="table table-bordered table-hover">

<thead>

<tr>

<th>Child</th>
<th>Vaccine</th>
<th>Booking Date</th>
<th>Status</th>

</tr>

</thead>

<tbody>

<?php

if(mysqli_num_rows($upcoming)>0){

while($row=mysqli_fetch_assoc($upcoming)){

?>

<tr>

<td><?php echo $row['child_name']; ?></td>

<td><?php echo $row['vaccine_name']; ?></td>

<td><?php echo $row['booking_date']; ?></td>

<td>

<?php

if($row['status']=="pending"){
echo "<span class='badge bg-warning text-dark'>Pending</span>";
}
elseif($row['status']=="approved"){
echo "<span class='badge bg-primary'>Approved</span>";
}
elseif($row['status']=="completed"){
echo "<span class='badge bg-success'>Completed</span>";
}
else{
echo "<span class='badge bg-danger'>Cancelled</span>";
}

?>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="4" class="text-center">

No Vaccination Schedule Found

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

<div class="footer">

© 2026 Vaccination Management System | Parent Dashboard

</div>


</body>

</html>