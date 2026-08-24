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

/* Get Hospital Request */

$request = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT *
FROM hospital_requests
WHERE id='$id'
"));

if(!$request){
    header("Location: manage-hospitals.php");
    exit();
}

/* Check Email Already Exists */

$check = mysqli_query($conn,"
SELECT *
FROM users
WHERE email='".$request['email']."'
");

if(mysqli_num_rows($check)==0){

    /* Password From Hospital Request */

    $password = $request['password'];

    /* Insert Into Users */

    mysqli_query($conn,"
    INSERT INTO users
    (
        name,
        email,
        password,
        role,
        phone,
        address,
        status
    )
    VALUES
    (
        '".$request['hospital_name']."',
        '".$request['email']."',
        '$password',
        'hospital',
        '".$request['phone']."',
        '".$request['address']."',
        'approved'
    )
    ");

    $user_id = mysqli_insert_id($conn);

    /* Insert Into Hospitals */

    mysqli_query($conn,"
    INSERT INTO hospitals
    (
        user_id,
        name,
        address,
        contact,
        city
    )
    VALUES
    (
        '$user_id',
        '".$request['hospital_name']."',
        '".$request['address']."',
        '".$request['phone']."',
        ''
    )
    ");

}

/* Update Request Status */

mysqli_query($conn,"
UPDATE hospital_requests
SET status='approved'
WHERE id='$id'
");

/* Redirect */

header("Location: manage-hospitals.php?approved=1");
exit();

?>