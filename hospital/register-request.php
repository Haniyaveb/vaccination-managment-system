<?php
include '../config/db.php';

$message = "";
$error = "";
$registered = false;
if(isset($_POST['register']))
{
    $hospital_name = mysqli_real_escape_string($conn,$_POST['hospital_name']);
    $manager_name  = mysqli_real_escape_string($conn,$_POST['manager_name']);
    $email         = mysqli_real_escape_string($conn,$_POST['email']);
    $password      = $_POST['password'];
    $confirm       = $_POST['confirm_password'];
    $phone         = mysqli_real_escape_string($conn,$_POST['phone']);
    $whatsapp      = mysqli_real_escape_string($conn,$_POST['whatsapp']);
    $address       = mysqli_real_escape_string($conn,$_POST['address']);
    $license       = mysqli_real_escape_string($conn,$_POST['license_no']);

    // Check Email Already Exists In Users Table

    $checkUser = mysqli_query($conn,"
    SELECT *
    FROM users
    WHERE email='$email'
    ");

    // Check Email Already Exists In Requests Table

    $checkRequest = mysqli_query($conn,"
    SELECT *
    FROM hospital_requests
    WHERE email='$email'
    AND status='pending'
    ");

    if(mysqli_num_rows($checkUser)>0)
    {
        $error = "Email already exists.";
    }
    elseif(mysqli_num_rows($checkRequest)>0)
    {
        $error = "Your request is already pending.";
    }
    elseif($password != $confirm)
    {
        $error = "Password and Confirm Password do not match.";
    }
    else
    {
        $password = md5($password);

        mysqli_query($conn,"
        INSERT INTO hospital_requests
        (
            hospital_name,
            manager_name,
            email,
            password,
            phone,
            whatsapp,
            address,
            license_no
        )
        VALUES
        (
            '$hospital_name',
            '$manager_name',
            '$email',
            '$password',
            '$phone',
            '$whatsapp',
            '$address',
            '$license'
        )
        ");
$message = "Registration request sent successfully. Please wait for Admin Approval.";
$registered = true;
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

<div class="col-lg-7">

<div class="card shadow-lg">

<div class="card-body p-5">

<div class="text-center mb-4">

<div class="logo">🏥</div>

<h2 class="fw-bold">
Hospital Registration
</h2>

<p class="text-muted">
Send Registration Request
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
<?php if(!$registered){ ?>
<form method="POST">

<div class="mb-3">

<label>Hospital Name</label>

<input
type="text"
name="hospital_name"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Manager Name</label>

<input
type="text"
name="manager_name"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
required>

</div>

<div class="row">

<div class="col-md-6 mb-3">

<label>Password</label>

<input
type="password"
name="password"
class="form-control"
required>

</div>

<div class="col-md-6 mb-3">

<label>Confirm Password</label>

<input
type="password"
name="confirm_password"
class="form-control"
required>

</div>

</div>

<div class="row">

<div class="col-md-6 mb-3">

<label>Phone</label>

<input
type="text"
name="phone"
class="form-control"
required>

</div>

<div class="col-md-6 mb-3">

<label>WhatsApp</label>

<input
type="text"
name="whatsapp"
class="form-control"
required>

</div>

</div>

<div class="mb-3">

<label>License Number</label>

<input
type="text"
name="license_no"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Hospital Address</label>

<textarea
name="address"
class="form-control"
rows="3"
required></textarea>

</div>

<button
type="submit"
name="register"
class="btn btn-primary w-100">

Send Registration Request

</button>

</form>
<?php } ?>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>