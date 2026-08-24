<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role']!='admin'){
    header("Location: ../login.php");
    exit();
}

include("../config/db.php");

/* Check ID */

if(!isset($_GET['id'])){
    header("Location: manage-hospitals.php");
    exit();
}

$id = (int)$_GET['id'];

/* Check Request */

$check = mysqli_query($conn,"
SELECT *
FROM hospital_requests
WHERE id='$id'
");

if(mysqli_num_rows($check)==0){
    header("Location: manage-hospitals.php");
    exit();
}

/* Reject Request */

mysqli_query($conn,"
UPDATE hospital_requests
SET status='rejected'
WHERE id='$id'
");

/* Redirect */

header("Location: manage-hospitals.php?rejected=1");
exit();

?>