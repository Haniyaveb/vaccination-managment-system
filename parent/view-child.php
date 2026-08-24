<style>

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Poppins',sans-serif;
    background:linear-gradient(135deg,#eef4ff,#f8fbff);
    min-height:100vh;
    padding:40px 0;
}

/* Main Card */

.profile-card{
    max-width:1100px;
    margin:auto;
    background:#fff;
    border-radius:30px;
    padding:40px;
    box-shadow:0 20px 50px rgba(0,0,0,.08);
}

/* Header */

.profile-header{
    background:linear-gradient(135deg,#0d6efd,#4ea5ff);
    border-radius:25px;
    padding:35px;
    color:#fff;
    margin-bottom:35px;
}

.profile-header h2{
    font-weight:700;
    margin-bottom:10px;
}

.profile-header p{
    margin:0;
    opacity:.9;
}

/* Child Info */

.child-photo{
    width:170px;
    height:170px;
    border-radius:50%;
    object-fit:cover;
    border:6px solid #fff;
    box-shadow:0 10px 30px rgba(0,0,0,.15);
}

.default-photo{
    width:170px;
    height:170px;
    border-radius:50%;
    background:#0d6efd;
    color:#fff;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:65px;
    font-weight:bold;
    margin:auto;
}

.info-box{
    background:#f8fbff;
    border-radius:20px;
    padding:25px;
    height:100%;
}

.info-box h5{
    color:#0d6efd;
    margin-bottom:20px;
    font-weight:700;
}

.info-item{
    margin-bottom:15px;
    font-size:15px;
}

.info-item strong{
    color:#344054;
    display:inline-block;
    width:170px;
}

/* Progress */

.progress-card{
    margin-top:35px;
    background:#f8fbff;
    padding:25px;
    border-radius:20px;
}

.progress{
    height:28px;
    border-radius:20px;
    overflow:hidden;
}

.progress-bar{
    font-weight:600;
}

/* Vaccination Table */

.table-card{
    margin-top:35px;
}

.table{
    border-radius:20px;
    overflow:hidden;
}

.table thead{
    background:#0d6efd;
    color:#fff;
}

.table th{
    padding:18px;
    text-align:center;
}

.table td{
    padding:18px;
    text-align:center;
    vertical-align:middle;
}

.table tbody tr:hover{
    background:#f4f8ff;
}

/* Status Badges */

.badge{
    padding:10px 18px;
    border-radius:30px;
    font-size:13px;
    font-weight:600;
}

/* Back Button */

.back-btn{
    background:#0d6efd;
    color:#fff;
    padding:12px 28px;
    border-radius:12px;
    text-decoration:none;
    transition:.3s;
    display:inline-block;
}

.back-btn:hover{
    background:#084fc7;
    color:#fff;
}

/* Mobile */

@media(max-width:768px){

.profile-card{
    padding:25px;
}

.child-photo,
.default-photo{
    width:130px;
    height:130px;
    font-size:50px;
}

.info-item strong{
    width:100%;
    display:block;
    margin-bottom:5px;
}

.profile-header{
    text-align:center;
}

}

</style>

<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: ../login.php");
    exit();
}

if(!isset($_GET['id']))
{
    header("Location: child-list.php");
    exit();
}

$id = intval($_GET['id']);

$query = mysqli_query($conn,"
SELECT *
FROM children
WHERE id='$id'
");

$child = mysqli_fetch_assoc($query);

if(!$child)
{
    die("Child Not Found");
}
?>

<h2><?php echo $child['name']; ?></h2>

<p><?php echo $child['dob']; ?></p>

<p><?php echo $child['gender']; ?></p>

<p><?php echo $child['blood_group']; ?></p>

<p><?php echo $child['bform']; ?></p>

<p><?php echo $child['birth_place']; ?></p>

<p><?php echo $child['birth_weight']; ?></p>

<p><?php echo $child['emergency_contact']; ?></p>

<p><?php echo $child['address']; ?></p>