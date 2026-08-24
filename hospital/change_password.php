<?php
include 'session.php';

$error = '';

if(isset($_POST['change_password']))
{
    $current_password = md5($_POST['current_password']);
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    $checkUser = mysqli_query($conn,"
    SELECT *
    FROM users
    WHERE id='$user_id'
    AND password='$current_password'
    ");

    if(mysqli_num_rows($checkUser) == 0)
    {
        $error = "Current password is incorrect.";
    }
    elseif($new_password != $confirm_password)
    {
        $error = "New password and Confirm password do not match.";
    }
    else
    {
        $new_password_md5 = md5($new_password);

        mysqli_query($conn,"
        UPDATE users
        SET password='$new_password_md5'
        WHERE id='$user_id'
        ");

        echo "
        <script>
            alert('Password changed successfully.');
            window.location='dashboard.php';
        </script>
        ";

        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Change Password</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="hospital.css">

</head>

<body>

<div class="sidebar">

    <div class="hospital-name">
        <h5><?php echo strtoupper($hospital_name); ?></h5>
    </div>

    <a href="dashboard.php">
        🏠 Dashboard
    </a>

    <a href="booking.php">
        📋 Booking Records
    </a>

    <a href="record.php">
        📄 Vaccination Records
    </a>

    <a href="vaccine_stock.php">
        💉 Vaccine Stock
    </a>

    <a href="logout.php">
        🚪 Logout
    </a>

</div>

<div class="main-content">

    <div class="container-fluid">

        <div class="row justify-content-center">

            <div class="col-lg-7">

                <div class="card shadow border-0">

                    <div class="card-header bg-primary text-white p-4">
                        <h3 class="mb-0">🔑 Change Password</h3>
                    </div>

                    <div class="card-body p-4">

                        <?php if($error){ ?>
                            <div class="alert alert-danger">
                                <?php echo $error; ?>
                            </div>
                        <?php } ?>

                        <form method="POST">

                            <div class="mb-3">
                                <label class="form-label">
                                    Current Password
                                </label>

                                <input
                                    type="password"
                                    name="current_password"
                                    class="form-control"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    New Password
                                </label>

                                <input
                                    type="password"
                                    name="new_password"
                                    class="form-control"
                                    required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">
                                    Confirm Password
                                </label>

                                <input
                                    type="password"
                                    name="confirm_password"
                                    class="form-control"
                                    required>
                            </div>

                            <button
                                type="submit"
                                name="change_password"
                                class="btn btn-primary">
                                Update Password
                            </button>

                            <a href="dashboard.php"
                               class="btn btn-secondary">
                                Back
                            </a>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>