<?php
session_start();
include("../config/db.php");

// Login Check
if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Parent ka pehla child
$childQuery = mysqli_query($conn,"
SELECT *
FROM children
WHERE parent_id='$user_id'
LIMIT 1
");

$child = mysqli_fetch_assoc($childQuery);

// Agar child nahi mila
if(!$child){
    die("No Child Found.");
}

$child_id = $child['id'];

// Vaccination Report
$reports = mysqli_query($conn,"
SELECT
vaccines.name AS vaccine_name,
hospitals.name AS hospital_name,
child_vaccinations.completed_date,
child_vaccinations.status,
child_vaccinations.remarks

FROM child_vaccinations

INNER JOIN vaccines
ON child_vaccinations.vaccine_id=vaccines.id

LEFT JOIN hospitals
ON child_vaccinations.hospital_id=hospitals.id

WHERE child_vaccinations.child_id='$child_id'

ORDER BY vaccines.id ASC
");
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Vaccination Report</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f4f7fc;
font-family:Arial;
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
.main-container{
    margin-left:260px;
    padding:30px;
    width:auto;
    max-width:calc(100% - 260px);
}

.report-card{
max-width:1000px;
margin:40px auto;
background:white;
padding:30px;
border-radius:20px;
box-shadow:0 10px 25px rgba(0,0,0,.15);
}

.table th{
background:#0d6efd;
color:white;
text-align:center;
}

.table td{
text-align:center;
vertical-align:middle;
}

.badge-completed{
background:#198754;
color:white;
padding:6px 15px;
border-radius:20px;
}

.badge-pending{
background:#dc3545;
color:white;
padding:6px 15px;
border-radius:20px;
}
.row{
    --bs-gutter-x:1.5rem;
    margin-left:0;
    margin-right:0;
}

@media print{

.print-btn{
display:none;
}

}

</style>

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

<div class="report-card">

<h2 class="text-primary mb-4">
🏥 VaxCare Vaccination Report
</h2>

<h4>Child Information</h4>

<div class="row mb-4">

<div class="col-md-4">

<b>Name</b><br>

<?php echo $child['name']; ?>

</div>

<div class="col-md-4">

<b>Date of Birth</b><br>

<?php echo $child['dob']; ?>

</div>

<div class="col-md-4">

<b>Gender</b><br>

<?php echo ucfirst($child['gender']); ?>

</div>

</div>

<h4>Vaccination History</h4>

<table class="table table-bordered">

<thead>

<tr>

<th>Vaccine</th>

<th>Hospital</th>

<th>Completed Date</th>

<th>Status</th>

<th>Remarks</th>

</tr>

</thead>

<tbody>

<?php

if(mysqli_num_rows($reports)>0){

while($row=mysqli_fetch_assoc($reports)){

?>

<tr>

<td><?php echo $row['vaccine_name']; ?></td>

<td>

<?php

echo $row['hospital_name'] ? $row['hospital_name'] : "-";

?>

</td>

<td>

<?php

echo $row['completed_date'] ? $row['completed_date'] : "-";

?>

</td>

<td>

<?php

if($row['status']=="completed"){

echo "<span class='badge-completed'>Completed</span>";

}
elseif($row['status']=="pending"){

echo "<span class='badge-pending'>Pending</span>";

}
else{

echo $row['status'];

}

?>

</td>

<td>

<?php

echo $row['remarks'] ? $row['remarks'] : "-";

?>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="5">

No Vaccination Record Found

</td>

</tr>

<?php

}

?>

</tbody>

</table>

<div class="text-center mt-4 print-btn">

<button onclick="window.print()" class="btn btn-primary">

Print Report

</button>

</div>

</div>

</div>

</body>
</html>