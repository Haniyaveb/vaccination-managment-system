
<?php
session_start();
include '../config/db.php';

$msg = '';

if(isset($_POST['register'])){

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = md5($_POST['password']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);

    $check = mysqli_query($conn,
        "SELECT id FROM users WHERE email='$email'");

    if(mysqli_num_rows($check) > 0){

        $msg = "
        <div class='alert alert-danger'>
            ❌ This email is already registered.
        </div>";

    }else{

        $sql = "INSERT INTO users
                (name,email,password,role,phone)
                VALUES
                ('$name','$email','$password','parent','$phone')";

        if(mysqli_query($conn,$sql)){

            $msg = "
            <div class='alert alert-success'>
                ✅ Registration Successful!
                <br>
                <a href='../login.php'>
                    Click here to Login
                </a>
            </div>";

        }else{

            $msg = "
            <div class='alert alert-danger'>
                Error: ".mysqli_error($conn)."
            </div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Parent Registration - VaxCare</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>


body{
    background:#f4f7fc;
    padding:20px 0;
}

.register-card{
    border:none;
    border-radius:15px;
}

.logo{
    font-size:40px;
    margin-bottom:5px;
}

.card-body{
    padding:25px !important;
}

h2{
    font-size:26px;
    margin-bottom:5px;
}

.text-muted{
    font-size:14px;
    margin-bottom:15px;
}

.form-label{
    margin-bottom:4px;
    font-size:14px;
}

.form-control{
    height:42px;
    border-radius:8px;
    font-size:14px;
}

.btn{
    border-radius:8px;
    height:42px;
}

hr{
    margin:15px 0;
}

</style>


</head>

<body>

<div class="container">

    <div class="row justify-content-center">

        <div class="col-lg-5 col-md-7">

            <div class="card shadow-lg register-card">

                <div class="card-body p-4">

                    <div class="text-center mb-3">

                        <div class="logo">
                            👨‍👩‍👧
                        </div>

                        <h2 class="fw-bold">
                            Parent Registration
                        </h2>

                        <p class="text-muted">
                            Vaccination Management System
                        </p>

                    </div>

                    <?php echo $msg; ?>

                    <form method="POST">

                        <div class="mb-3">

                            <label class="form-label">
                                Full Name
                            </label>

                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                placeholder="Enter full name"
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
                                placeholder="Enter email"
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
                                placeholder="Create password"
                                required>

                        </div>

                        <div class="mb-4">

                            <label class="form-label">
                                Phone Number
                            </label>

                            <input
                                type="text"
                                name="phone"
                                class="form-control"
                                placeholder="Enter phone number"
                                required>

                        </div>

                        <button
                            type="submit"
                            name="register"
                            class="btn btn-primary btn-lg w-100">

                            Register

                        </button>

                    </form>

                    <hr>

                    <div class="text-center">

                        <p class="mb-2">
                            Already have an account?
                        </p>

                        <a href="../login.php"
                           class="btn btn-outline-success">

                            Login

                        </a>

                    </div>

                    <div class="text-center mt-4">

                        <a href="../register.php"
                           class="text-decoration-none">

                            ← Back

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>
```
