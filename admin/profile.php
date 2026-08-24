<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role']!='admin'){
    header("Location: ../login.php");
    exit();
}

include("../config/db.php");

$user_id = $_SESSION['user_id'];
$page = "profile";

$message = "";
$error = "";

/* ===========================
   CHANGE PASSWORD
=========================== */

if(isset($_POST['change_password'])){

    $current_password = md5(trim($_POST['current_password']));
    $new_password = md5(trim($_POST['new_password']));
    $confirm_password = md5(trim($_POST['confirm_password']));

    if($new_password != $confirm_password){

        $error = "New Password and Confirm Password do not match.";

    }else{

        $check = mysqli_query($conn,"
        SELECT *
        FROM users
        WHERE id='$user_id'
        AND password='$current_password'
        ");

        if(mysqli_num_rows($check)==1){

            mysqli_query($conn,"
            UPDATE users
            SET password='$new_password'
            WHERE id='$user_id'
            ");

            $message = "Password Updated Successfully.";

        }else{

            $error = "Current Password is Incorrect.";

        }

    }

}

/* ===========================
   USER DETAILS
=========================== */

$user = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT *
FROM users
WHERE id='$user_id'
"));
?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Admin Profile</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="style.css">

</head>

<body>

<?php include("sidebar.php"); ?>

<div class="main-content">

<div class="header">

<h2>
My Profile
</h2>

<p>
View your account information
</p>

</div>

<div class="row justify-content-center">

<div class="col-lg-8">

<div class="card shadow border-0">

<div class="card-body">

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

<div class="text-center mb-4">

<?php
if(!empty($user['image'])){
?>

<img
src="../uploads/<?php echo $user['image']; ?>"
width="140"
height="140"
style="border-radius:50%;object-fit:cover;border:5px solid #0d6efd;">

<?php
}else{
?>

<img
src="../uploads/default.png"
width="140"
height="140"
style="border-radius:50%;object-fit:cover;border:5px solid #0d6efd;">

<?php } ?>

<h3 class="mt-3">

<?php echo $user['name']; ?>

</h3>

<span class="badge bg-primary">

Administrator

</span>

</div>

<table class="table table-bordered">

<tr>

    <th width="30%">
        Name
    </th>

    <td>
        <?php echo $user['name']; ?>
    </td>

</tr>

<tr>

    <th>
        Email
    </th>

    <td>
        <?php echo $user['email']; ?>
    </td>

</tr>

<tr>

    <th>
        Role
    </th>

    <td>
        <?php echo ucfirst($user['role']); ?>
    </td>

</tr>

<tr>

    <th>
        Phone
    </th>

    <td>

        <?php
        echo !empty($user['phone'])
        ? $user['phone']
        : 'Not Added';
        ?>

    </td>

</tr>

<tr>

    <th>
        CNIC
    </th>

    <td>

        <?php
        echo !empty($user['cnic'])
        ? $user['cnic']
        : 'Not Added';
        ?>

    </td>

</tr>

<tr>

    <th>
        Address
    </th>

    <td>

        <?php
        echo !empty($user['address'])
        ? $user['address']
        : 'Not Added';
        ?>

    </td>

</tr>

<tr>

    <th>
        Account Created
    </th>

    <td>

        <?php
        echo date("d M Y",strtotime($user['created_at']));
        ?>

    </td>

</tr>

</table>

<div class="text-center mt-4">

<a href="edit_profile.php"
class="btn btn-primary me-2">

    ✏️ Edit Profile

</a>

<button
type="button"
class="btn btn-outline-dark"
data-bs-toggle="modal"
data-bs-target="#changePasswordModal">

    🔑 Change Password

</button>

</div>

</div>

</div>

</div>

</div>

</div>

<!-- Change Password Modal -->

<div class="modal fade" id="changePasswordModal" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <form method="POST">

                <div class="modal-header">

                    <h5 class="modal-title">
                        🔑 Change Password
                    </h5>

                    <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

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

                    <div class="mb-3">

                        <label class="form-label">
                            Confirm Password
                        </label>

                        <input
                        type="password"
                        name="confirm_password"
                        class="form-control"
                        required>

                    </div>

                </div>

                <div class="modal-footer">

                    <button
                    type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal">

                        Cancel

                    </button>

                    <button
                    type="submit"
                    name="change_password"
                    class="btn btn-primary">

                        Update Password

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<?php
if($message!=""){
?>

<script>

document.addEventListener("DOMContentLoaded",function(){

    var modal=document.getElementById("changePasswordModal");

    var bsModal=bootstrap.Modal.getOrCreateInstance(modal);

    bsModal.hide();

});

</script>

<?php
}
?>

</body>

</html>