<?php

/*====================================
    SEARCH
====================================*/

$search = "";

if(isset($_GET['search']))
{
    $search = mysqli_real_escape_string($conn, $_GET['search']);
}


/*====================================
    ADD NEW VACCINE
====================================*/

if(isset($_POST['add_vaccine']))
{

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $dose = mysqli_real_escape_string($conn, $_POST['dose']);
    $age = (int)$_POST['age'];
    $dose_number = (int)$_POST['dose_number'];
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    $check = mysqli_query($conn,"
        SELECT id
        FROM vaccines
        WHERE name='$name'
        AND dose='$dose'
    ");

    if(mysqli_num_rows($check) > 0)
    {
        header("Location: vaccine-availability.php?exists=1");
        exit();
    }

    mysqli_query($conn,"
        INSERT INTO vaccines
        (
            name,
            dose,
            age,
            dose_number,
            description
        )
        VALUES
        (
            '$name',
            '$dose',
            '$age',
            '$dose_number',
            '$description'
        )
    ");

    $vaccine_id = mysqli_insert_id($conn);

    mysqli_query($conn,"
        INSERT INTO admin_vaccine_stock
        (
            vaccine_id,
            stock
        )
        VALUES
        (
            '$vaccine_id',
            0
        )
    ");

    header("Location: vaccine-availability.php?added=1");
    exit();

}


/*====================================
    DELETE VACCINE
====================================*/

if(isset($_GET['delete']))
{

    $id = (int)$_GET['delete'];

    mysqli_query($conn,"
        DELETE FROM admin_vaccine_stock
        WHERE vaccine_id='$id'
    ");

    mysqli_query($conn,"
        DELETE FROM vaccines
        WHERE id='$id'
    ");

    header("Location: vaccine-availability.php?deleted=1");
    exit();

}


/*====================================
    UPDATE STOCK
====================================*/

if(isset($_POST['update_stock']))
{

    $vaccine_id = (int)$_POST['vaccine_id'];
    $stock = (int)$_POST['stock'];

    $check = mysqli_query($conn,"
        SELECT id
        FROM admin_vaccine_stock
        WHERE vaccine_id='$vaccine_id'
    ");

    if(mysqli_num_rows($check) > 0)
    {

        mysqli_query($conn,"
            UPDATE admin_vaccine_stock
            SET stock='$stock'
            WHERE vaccine_id='$vaccine_id'
        ");

    }
    else
    {

        mysqli_query($conn,"
            INSERT INTO admin_vaccine_stock
            (
                vaccine_id,
                stock
            )
            VALUES
            (
                '$vaccine_id',
                '$stock'
            )
        ");

    }

    header("Location: vaccine-availability.php?updated=1");
    exit();

}


/*====================================
    EDIT VACCINE
====================================*/

if(isset($_POST['update_vaccine']))
{

    $id = (int)$_POST['id'];

    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $dose = mysqli_real_escape_string($conn,$_POST['dose']);
    $age = (int)$_POST['age'];
    $dose_number = (int)$_POST['dose_number'];
    $description = mysqli_real_escape_string($conn,$_POST['description']);

    mysqli_query($conn,"
        UPDATE vaccines
        SET
            name='$name',
            dose='$dose',
            age='$age',
            dose_number='$dose_number',
            description='$description'
        WHERE id='$id'
    ");

    header("Location: vaccine-availability.php?edited=1");
    exit();

}


/*====================================
    LOAD SINGLE VACCINE
====================================*/

$edit = null;

if(isset($_GET['edit']))
{

    $id = (int)$_GET['edit'];

    $result = mysqli_query($conn,"
        SELECT *
        FROM vaccines
        WHERE id='$id'
    ");

    if(mysqli_num_rows($result) > 0)
    {
        $edit = mysqli_fetch_assoc($result);
    }

}


/*====================================
    LOAD ALL VACCINES
====================================*/

$query = mysqli_query($conn,"
SELECT

vaccines.id,
vaccines.name,
vaccines.dose,
vaccines.age,
vaccines.dose_number,
vaccines.description,

IFNULL(admin_vaccine_stock.stock,0) AS stock

FROM vaccines

LEFT JOIN admin_vaccine_stock
ON vaccines.id = admin_vaccine_stock.vaccine_id

WHERE vaccines.name LIKE '%$search%'

ORDER BY vaccines.id DESC
");




if(!$query)
{
    die("SQL Error: " . mysqli_error($conn));
}

?>