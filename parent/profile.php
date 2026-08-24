<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$user = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT *
FROM users
WHERE id='$user_id'
"));


$profileComplete = false;

if(
    !empty(trim($user['phone'])) &&
    !empty(trim($user['address'])) &&
    !empty(trim($user['cnic'])) &&
    !empty(trim($user['image']))
){
    $profileComplete = true;
}

$editMode = false;

if(isset($_GET['edit'])){
    $editMode = true;
}


if(isset($_POST['update_profile']))
{
    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $phone = mysqli_real_escape_string($conn,$_POST['phone']);
    $address = mysqli_real_escape_string($conn,$_POST['address']);
    $cnic = mysqli_real_escape_string($conn,$_POST['cnic']);

    $image = $user['image'];

    if(!empty($_FILES['image']['name']))
    {
        $image = time()."_".$_FILES['image']['name'];

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            "../uploads/".$image
        );
    }

    mysqli_query($conn,"
    UPDATE users
    SET
    name='$name',
    phone='$phone',
    address='$address',
    cnic='$cnic',
    image='$image'
    WHERE id='$user_id'
    ");

    echo "<script>
    alert('Profile Updated Successfully');
    window.location='profile.php';
    </script>";
}
?>



<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Poppins',sans-serif;
    margin:0;
    padding:0;
    overflow-x:hidden;
    background:#eef4ff;
}
.sidebar{
    position:fixed;
    top:0;
    left:0;
    width:260px;
    height:100vh;
    background:#0d6efd;
    padding:25px 20px;
    /* overflow-y:auto; */
    z-index:1000;
    box-shadow:5px 0 20px rgba(0,0,0,.1);
}


.sidebar h2{

    color:#fff;
    text-align:center;
    margin-bottom:30px;
    font-size:28px;
    font-weight:700;

}

.sidebar a{

    display:block;

    color:#fff;

    text-decoration:none;

    padding:15px 20px;

    margin-bottom:5px;

    border-radius:12px;

    transition:.3s;

    font-weight:500;

}

.sidebar a:hover{

    background:#fff;

    color:#0d6efd;

    padding-left:28px;

}
/* Card */

 .profile-card{
    margin-left:260px;
    
    max-width:950px;
    width: 100%;
    /* margin:0 auto; */

    background:#fff;

    border-radius:20px;

    padding:100px;

    box-shadow:0 15px 40px rgba(0,0,0,.08);
}

/* Background Circles */

.profile-card::before{
    content:"";
    position:absolute;
    width:320px;
    height:320px;
    border-radius:50%;
    background:linear-gradient(135deg,#0d6efd20,#4ea5ff20);
    top:-150px;
    right:-120px;
}

.profile-card::after{
    content:"";
    position:absolute;
    width:230px;
    height:230px;
    border-radius:50%;
    background:linear-gradient(135deg,#0d6efd15,#4ea5ff15);
    bottom:-100px;
    left:-100px;
}

/* Heading */

.profile-header{
    text-align:center;
    margin-bottom:20px;
}

.profile-header h2{
    color:#0d6efd;
    font-size:34px;
    font-weight:700;
}

.profile-header p{
    color:#666;
}


/* form{

    width:100%;
    max-width:900px;

    margin:auto;

    background:#fff;

    border-radius:25px;

    padding:35px;

    box-shadow:0 10px 35px rgba(0,0,0,.08);

} */

/* Image */

.profile-image-box{

    width:150px;

    margin:0 auto 30px;

    position:relative;

}

.profile-image{

    width:150px;

    height:150px;

    border-radius:50%;

    object-fit:cover;

    border:5px solid #fff;

    box-shadow:0 10px 25px rgba(0,0,0,.15);

}

.camera-icon{
    position:absolute;
    bottom:5px;
    right:5px;
    width:42px;
    height:42px;
    background:#0d6efd;
    color:#fff;
    border-radius:50%;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:18px;
    box-shadow:0 8px 20px rgba(13,110,253,.30);
}

/* Labels */

.mb-3{

   
    margin:18px 0;


}

.form-label{

    display:block;

    margin-bottom:6px;

    font-size:15px;

    font-weight:600;

    color:#333;

}

/* Inputs */

.form-control{

    width:90%;

    height:55px;

    margin:0;

    padding:0 18px;

    border:1px solid #dbe5f3;

    border-radius:12px;

    background:#f8fbff;

    transition:.3s;

    box-sizing:border-box;

}

textarea.form-control{
   
    min-height:130px;

    resize:none;
}

.form-control:hover{
    background:#fff;
    transform:translateY(-2px);
}

.form-control:focus{
    background:#fff;
    box-shadow:
    0 0 0 5px rgba(13,110,253,.12),
    0 10px 25px rgba(13,110,253,.15);
}

input[readonly]{
    background:#eef2f7;
}

/* File */

input[type=file]{
     padding-top:16px;
}

/* Button */

.update-btn{

    width:100%;

    height:55px;

    border:none;

    border-radius:12px;

    background:#0d6efd;

    color:#fff;

    font-size:17px;

    font-weight:600;

    cursor:pointer;

    margin-top:25px;

    transition:.3s;

}

.update-btn:hover{

    background:#0056d6;

}



/* Mobile */

@media(max-width:768px){

.profile-card{
padding:25px;
border-radius:25px;
}

.profile-header h2{
font-size:28px;
}

.profile-image{
width:120px;
height:120px;
}

.profile-image-box{
width:120px;
}

}

</style>

<div class="sidebar">

<h2>Parent</h2>

<a href="../index.php">Home</a>
<a href="dashboard.php">Dashboard</a>
<a href="add-child.php">Add Child</a>
<a href="child-list.php">Child List</a>
<a href="book-hospital.php">Book Hospital</a>
<a href="reports.php">Reports</a>
<a href="profile.php">Profile</a>
<a href="../authentication/logout.php">Logout</a>

</div>

<div class="profile-card">
<?php

if($profileComplete && !$editMode){

?>

<div class="profile-view">

<div class="profile-header">

<?php

if(!empty($user['image'])){

?>

<img
src="../uploads/<?php echo $user['image']; ?>"
class="profile-image">

<?php

}else{

?>

<img
src="../assets/images/user.png"
class="profile-image">

<?php } ?>

<h2><?php echo $user['name']; ?></h2>

<p><?php echo $user['email']; ?></p>

</div>

<div class="profile-details">

<div class="detail-box">

<h4>Phone</h4>

<p><?php echo $user['phone']; ?></p>

</div>

<div class="detail-box">

<h4>CNIC</h4>

<p><?php echo $user['cnic']; ?></p>

</div>

<div class="detail-box">

<h4>Address</h4>

<p><?php echo $user['address']; ?></p>

</div>

</div>

<a
href="profile.php?edit=1"
class="edit-btn">

✏ Edit Profile

</a>

</div>

<?php
} else {
?>
<div class="profile-header">
    <h2>👤 My Profile</h2>
    <p>Manage your personal information</p>
</div>

<div class="text-center mb-4">
<div class="profile-image-box">


<?php if(!empty($user['image'])){ ?>

<img src="../uploads/<?php echo $user['image']; ?>" class="profile-image">

<?php } else { ?>

<img src="../assets/images/user.png" class="profile-image">

<?php } ?>

<div class="camera-icon">
📷
</div>

</div>

</div>



<form method="POST" enctype="multipart/form-data">
    <div class="mb-3">
        <label class="form-label" >Full Name</label>
<input
type="name"
name="name"
class="form-control"
placeholder="Eneter your name"
 value="<?php echo $user['name']; ?>" 
required>
</div>
 <div class="mb-3">
        <label class="form-label" >Phone</label>
<input
type="number"
name="phone"
class="form-control"
placeholder="Eneter your PHONE"
value="<?php echo $user['phone']; ?>">
</div>
 <div class="mb-3">
        <label class="form-label" >Email</label>
<input
type="email"
class="form-control"
placeholder="Eneter your email"
value="<?php echo $user['email']; ?>"
readonly>
</div>

 <div class="mb-3">
        <label class="form-label" >Address</label>
<textarea
name="address"
class="form-control"
placeholder="Address">
<?php echo $user['address']; ?>
</textarea>
</div>
<div class="mb-3">
        <label class="form-label" >CNIC</label>
<input
type="text"
name="cnic"
class="form-control"
placeholder="Eneter your CNIC"
value="<?php echo $user['cnic']; ?>">
</div>


<input
type="file"
name="image"
class="form-control">




<button
type="submit"
name="update_profile"
class="update-btn">
💾 Upload Profile
</button>


</form>
<?php } ?>
</div>