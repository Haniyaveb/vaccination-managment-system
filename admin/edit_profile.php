<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role']!='admin'){
    header("Location: ../login.php");
    exit();
}

include("../config/db.php");

$page = "profile";

$user_id = $_SESSION['user_id'];

$user = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT *
FROM users
WHERE id='$user_id'
"));

if(isset($_POST['update'])){

    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $phone = mysqli_real_escape_string($conn,$_POST['phone']);
    $cnic = mysqli_real_escape_string($conn,$_POST['cnic']);
    $address = mysqli_real_escape_string($conn,$_POST['address']);

    $image = $user['image'];

    if(!empty($_FILES['image']['name'])){

        $image = time()."_".$_FILES['image']['name'];

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            "../uploads/".$image
        );
    }

    mysqli_query($conn,"
    UPDATE users SET

    name='$name',
    phone='$phone',
    cnic='$cnic',
    address='$address',
    image='$image'

    WHERE id='$user_id'
    ");

    $_SESSION['name']=$name;

    header("Location: profile.php");
    exit();

}
?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>Edit Profile</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="style.css">

</head>

<body>

<?php include("sidebar.php"); ?>

<div class="main-content">

<div class="header">

<h2>Edit Profile</h2>

<p>Update your account information</p>

</div>

<div class="row justify-content-center">

<div class="col-lg-8">

<div class="card shadow">

<div class="card-body">

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">

    <label class="form-label">
        Name
    </label>

    <input
    type="text"
    name="name"
    class="form-control"
    value="<?php echo $user['name']; ?>"
    required>

</div>

<div class="mb-3">

    <label class="form-label">
        Email
    </label>

    <input
    type="email"
    class="form-control"
    value="<?php echo $user['email']; ?>"
    readonly>

</div>

<div class="mb-3">

    <label class="form-label">
        Phone
    </label>

    <input
    type="text"
    name="phone"
    class="form-control"
    value="<?php echo $user['phone']; ?>">

</div>

<div class="mb-3">

    <label class="form-label">
        CNIC
    </label>

    <input
    type="text"
    name="cnic"
    class="form-control"
    value="<?php echo $user['cnic']; ?>">

</div>

<div class="mb-3">

    <label class="form-label">
        Address
    </label>

    <textarea
    name="address"
    class="form-control"
    rows="3"><?php echo $user['address']; ?></textarea>

</div>

<div class="mb-3">

    <label class="form-label">
        Profile Image
    </label>

    <input
    type="file"
    name="image"
    class="form-control">

</div>

<?php
if(!empty($user['image'])){
?>

<div class="text-center mb-4">

    <img
    src="../uploads/<?php echo $user['image']; ?>"
    width="120"
    height="120"
    style="border-radius:50%; object-fit:cover; border:4px solid #0d6efd;">

</div>

<?php } ?>

<div class="text-center">

<button
type="submit"
name="update"
class="btn btn-primary">

    💾 Save Changes

</button>

<a href="profile.php"
class="btn btn-secondary ms-2">

    ↩ Back to Profile

</a>

</div>

</form>

</div>

</div>

</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>