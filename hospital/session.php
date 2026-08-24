<?php
session_start();
include("../config/db.php");

/* ==========================
   LOGIN CHECK
========================== */

if(
    !isset($_SESSION['user_id']) ||
    $_SESSION['role'] != 'hospital'
){
    header("Location: ../login.php");
    exit();
}

/* ==========================
   USER INFORMATION
========================== */

$user_id = $_SESSION['user_id'];

$userQuery = mysqli_query($conn,"
SELECT *
FROM users
WHERE id='$user_id'
");

$user = mysqli_fetch_assoc($userQuery);

/* ==========================
   HOSPITAL INFORMATION
========================== */

$hospitalQuery = mysqli_query($conn,"
SELECT *
FROM hospitals
WHERE user_id='$user_id'
");

$hospital = mysqli_fetch_assoc($hospitalQuery);

if(!$hospital)
{
    die("Hospital information not found.");
}

/* ==========================
   VARIABLES
========================== */

$hospital_id   = $hospital['id'];
$hospital_name = $hospital['name'];
$hospital_city = $hospital['city'];
$hospital_phone = $hospital['contact'];
$hospital_address = $hospital['address'];

?>