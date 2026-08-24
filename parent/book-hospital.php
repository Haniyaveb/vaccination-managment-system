<?php
session_start();
include '../config/db.php';

// Children
$children = mysqli_query($conn,"
SELECT id,name
FROM children
ORDER BY name
");

// Hospitals
$hospitals = mysqli_query($conn,"
SELECT id,name
FROM hospitals
ORDER BY name
");

// Vaccines
$vaccines = mysqli_query($conn,"
SELECT id,name
FROM vaccines
ORDER BY name
");
if(isset($_POST['book'])){

    $child_id = (int)$_POST['child_id'];
    $hospital_id = (int)$_POST['hospital_id'];
    $vaccine_id = (int)$_POST['vaccine_id'];
    $booking_date = $_POST['booking_date'];
    $notes = mysqli_real_escape_string($conn,$_POST['notes']);

    mysqli_query($conn,"
    INSERT INTO bookings
    (
        child_id,
        hospital_id,
        vaccine_id,
        booking_date,
        status,
        notes
    )
    VALUES
    (
        '$child_id',
        '$hospital_id',
        '$vaccine_id',
        '$booking_date',
        'pending',
        '$notes'
    )
    ");
        
     header("Location: book-hospital.php?booked=1");
    exit();
}

 if(isset($_GET['booked'])){ ?>

<div class="alert alert-success">
    Appointment booked successfully.
</div>

<?php } ?>


<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Book Appointment - VaxCare</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

body{
background:linear-gradient(135deg,#e3f2fd,#f8f9fa);
font-family:Arial,sans-serif;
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
.booking-card{
max-width:850px;
margin:50px auto;
background:#fff;
padding:40px;
border-radius:20px;
box-shadow:0 10px 30px rgba(0,0,0,.12);
}

.header-section{
background:#0d6efd;
color:#fff;
padding:25px;
border-radius:15px;
margin-bottom:30px;
}

.form-control,
.form-select{
height:50px;
border-radius:10px;
}

.book-btn{
width:100%;
padding:14px;
font-size:18px;
font-weight:bold;
border-radius:10px;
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

<div class="booking-card">

<div class="header-section">

<h2>
<i class="bi bi-calendar-check"></i>
Book Vaccine Appointment
</h2>

<p class="mb-0">
Book vaccination appointment for your child.
</p>

</div>



<form method="POST">

<!-- Child -->

<div class="mb-3">

<label class="form-label">
Child
</label>

<select name="child_id" class="form-select" required>

<option value="">Select Child</option>

<?php while($c=mysqli_fetch_assoc($children)){ ?>

<option value="<?php echo $c['id']; ?>">

<?php echo $c['name']; ?>

</option>

<?php } ?>

</select>

</div>

<!-- Hospital -->

<div class="mb-3">

<label class="form-label">
Hospital
</label>

<select name="hospital_id" class="form-select" required>

<option value="">Select Hospital</option>

<?php while($h=mysqli_fetch_assoc($hospitals)){ ?>

<option value="<?php echo $h['id']; ?>">

<?php echo $h['name']; ?>

</option>

<?php } ?>

</select>

</div>

<!-- Vaccine -->

<div class="mb-3">

<label class="form-label">
Vaccine
</label>

<select name="vaccine_id" class="form-select" required>

<option value="">Select Vaccine</option>

<?php while($v=mysqli_fetch_assoc($vaccines)){ ?>

<option value="<?php echo $v['id']; ?>">

<?php echo $v['name']; ?>

</option>

<?php } ?>

</select>

</div>

<!-- Date -->

<div class="mb-3">

<label class="form-label">
Appointment Date
</label>

<input
type="date"
name="booking_date"
class="form-control"
required>

</div>

<!-- Time -->

<div class="mb-3">

<label class="form-label">
Appointment Time
</label>

<input
type="time"
name="booking_time"
class="form-control">

</div>

<!-- Notes -->

<div class="mb-3">

<label class="form-label">
Notes
</label>

<textarea
name="notes"
class="form-control"
rows="3"
placeholder="Optional"></textarea>

</div>

<button
type="submit"
name="book"
class="btn btn-primary book-btn">

<i class="bi bi-check-circle"></i>

Book Appointment


</button>

</form>

</div>

</div>

</body>

</html>