<?php
session_start();
include("../config/db.php");

/* ==========================
   APPROVE REQUEST
========================== */

if(isset($_POST['approve']))
{
    $request_id   = (int)$_POST['request_id'];
    $approved_qty = (int)$_POST['approved_qty'];

    // Get Request Details
    $request = mysqli_query($conn,"
        SELECT *
        FROM restock_requests
        WHERE id='$request_id'
    ");

    if(mysqli_num_rows($request)==0)
    {
        header("Location: vaccine_restock_request.php");
        exit();
    }

    $request = mysqli_fetch_assoc($request);

    $hospital_id = $request['hospital_id'];
    $vaccine_id  = $request['vaccine_id'];

    // Check Existing Stock
    $stock = mysqli_query($conn,"
        SELECT *
        FROM hospital_vaccines
        WHERE hospital_id='$hospital_id'
        AND vaccine_id='$vaccine_id'
    ");

    if(mysqli_num_rows($stock)>0)
    {
        mysqli_query($conn,"
            UPDATE hospital_vaccines
            SET quantity = quantity + $approved_qty
            WHERE hospital_id='$hospital_id'
            AND vaccine_id='$vaccine_id'
        ");
    }
    else
    {
        // Insert New Stock (NO arrival_date)
        mysqli_query($conn,"
            INSERT INTO hospital_vaccines
            (hospital_id, vaccine_id, quantity)
            VALUES
            ('$hospital_id','$vaccine_id','$approved_qty')
        ");
    }

    // Approve Request
    mysqli_query($conn,"
        UPDATE restock_requests
        SET
            approved_qty='$approved_qty',
            status='approved'
        WHERE id='$request_id'
    ");

    header("Location: vaccine_restock_request.php?approved=1");
    exit();
}

/* ==========================
   REJECT REQUEST
========================== */

if(isset($_POST['reject']))
{
    $request_id = (int)$_POST['request_id'];

    mysqli_query($conn,"
        UPDATE restock_requests
        SET status='rejected'
        WHERE id='$request_id'
    ");

    header("Location: vaccine_restock_request.php?rejected=1");
    exit();
}

header("Location: vaccine_restock_request.php");
exit();