<?php
include '../config/db.php';

$message = "";
$error = "";

if(isset($_POST['register']))
{
    $name     = mysqli_real_escape_string($conn,$_POST['name']);
    $email    = mysqli_real_escape_string($conn,$_POST['email']);
    $pass     = md5($_POST['password']);
    $phone    = mysqli_real_escape_string($conn,$_POST['phone']);
    $city     = mysqli_real_escape_string($conn,$_POST['city']);
    $address  = mysqli_real_escape_string($conn,$_POST['address']);

    // Email Check
    $check = mysqli_query($conn,"
    SELECT *
    FROM users
    WHERE email='$email'
    ");

    if(mysqli_num_rows($check)>0)
    {
        $error = "This email is already registered.";
    }
    else
    {
        // Users Table
        mysqli_query($conn,"
        INSERT INTO users
        (name,email,password,phone,role,status)
        VALUES
        ('$name','$email','$pass','$phone','hospital','pending')
        ");

        $user_id = mysqli_insert_id($conn);

        // Hospital Table
        mysqli_query($conn,"
        INSERT INTO hospitals
        (user_id,name,address,contact,city)
        VALUES
        ('$user_id','$name','$address','$phone','$city')
        ");

        $message = "Hospital Registered Successfully! Please wait for Admin Approval.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Hospital Registration</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f7fc;
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.card{
    border:none;
    border-radius:20px;
}

.logo{
    font-size:70px;
}

.form-control{
    border-radius:10px;
}

.btn{
    border-radius:10px;
    height:48px;
}

</style>

</head>

<body>

<div class="container">

<div class="row justify-content-center">

<div class="col-lg-6">

<div class="card shadow-lg">

<div class="card-body p-5">

<div class="text-center mb-4">

<div class="logo">
🏥
</div>

<h2 class="fw-bold">
Hospital Registration
</h2>

<p class="text-muted">
Create Your Hospital Account
</p>

</div>

<?php if($message!=""){ ?>

<div class="alert alert-success">

<?php echo $message; ?>

</div>

<?php } ?>

<?php if($error!=""){ ?>

<div class="alert alert-danger">

<?php echo $error; ?>

</div>

<?php } ?>

<form method="POST">

<div class="mb-3">

<label class="form-label">
Hospital Name
</label>

<input
type="text"
name="name"
class="form-control"
placeholder="Enter Hospital Name"
required>

</div>

<div class="mb-3">

<label class="form-label">
Email Address
</label>

<input
type="email"
name="email"
class="form-control"
placeholder="Enter Email"
required>

</div>

<div class="mb-3">

<label class="form-label">
Password
</label>

<input
type="password"
name="password"
class="form-control"
placeholder="Enter Password"
required>

</div>

<div class="mb-3">

<label class="form-label">
Phone Number
</label>

<input
type="text"
name="phone"
class="form-control"
placeholder="03XXXXXXXXX"
required>

</div>

<div class="mb-3">

<label class="form-label">
City
</label>

<input
type="text"
name="city"
class="form-control"
placeholder="Enter City"
required>

</div>

<div class="mb-4">

<label class="form-label">
Hospital Address
</label>

<textarea
name="address"
class="form-control"
rows="3"
placeholder="Enter Complete Address"
required></textarea>

</div>

<button
type="submit"
name="register"
class="btn btn-primary w-100">

Register Hospital

</button>

</form>

<hr>

<div class="text-center">

Already have an account?

<br><br>

<a href="../login.php" class="btn btn-outline-success">

Login Here

</a>

</div>

</div>

</div>

</div>

</div>

</div>

</body>
</html>