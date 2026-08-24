<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: ../login.php");
    exit();
}

$parent_id = $_SESSION['user_id'];
$getParent = mysqli_query($conn,"
SELECT name
FROM users
WHERE id='$parent_id'
");

$parent = mysqli_fetch_assoc($getParent);
if(isset($_POST['add_child']))
{
    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $blood_group = $_POST['blood_group'];
    $bform = mysqli_real_escape_string($conn,$_POST['bform']);
    $birth_place = mysqli_real_escape_string($conn,$_POST['birth_place']);
    $birth_weight = $_POST['birth_weight'];
    $emergency_contact = mysqli_real_escape_string($conn,$_POST['emergency_contact']);
    $address = mysqli_real_escape_string($conn,$_POST['address']);

    // Photo Upload
    $photo = "";

    if(!empty($_FILES['photo']['name']))
    {
        $photo = time()."_".$_FILES['photo']['name'];

        move_uploaded_file(
            $_FILES['photo']['tmp_name'],
            "../uploads/".$photo
        );
    }

    // Insert Child
    mysqli_query($conn,"
    INSERT INTO children
    (
        parent_id,
        name,
        dob,
        gender,
        blood_group,
        bform,
        birth_place,
        birth_weight,
        emergency_contact,
        photo,
        address
    )
    VALUES
    (
        '$parent_id',
        '$name',
        '$dob',
        '$gender',
        '$blood_group',
        '$bform',
        '$birth_place',
        '$birth_weight',
        '$emergency_contact',
        '$photo',
        '$address'
    )
    ");

    $child_id = mysqli_insert_id($conn);

    // Generate Vaccination Schedule
    $vaccines = mysqli_query($conn,"SELECT * FROM vaccines");

    while($vaccine = mysqli_fetch_assoc($vaccines))
    {
        $schedule_date = date(
            "Y-m-d",
            strtotime($dob." +".$vaccine['age_in_days']." days")
        );

        mysqli_query($conn,"
        INSERT INTO child_vaccinations
        (
            child_id,
            vaccine_id,
            scheduled_date,
            status
        )
        VALUES
        (
            '$child_id',
            '".$vaccine['id']."',
            '$schedule_date',
            'pending'
        )
        ");
    }

    echo "
    <script>
    alert('Child Added Successfully');
    window.location='child-list.php';
    </script>
    ";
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
  
    margin:0;
    font-family:'Poppins',sans-serif;
    background:#f5f7fb;
     overflow-x:hidden;
     width: 100%
}


/* Main Form Container */


 



.child-card{
     margin-left:260px;
    max-width:950px;
    width: 100%;
    /* margin:0 auto; */

    background:#fff;

    border-radius:20px;

    padding:100px;

    box-shadow:0 15px 40px rgba(0,0,0,.08);

}

/* Decorative Shapes */

.child-card::before{
    content:"";
    position:absolute;
    width:350px;
    height:350px;
    background:linear-gradient(135deg,#0d6efd20,#4ea5ff20);
    border-radius:100%;
    top:-150px;
    right:-150px;
}

.child-card::after{
    content:"";
    position:absolute;
    width:250px;
    height:250px;
    /* background:linear-gradient(135deg,#0d6efd15,#4ea5ff15); */
    border-radius:100%;
    bottom:-100px;
    left:-100px;
}

/* Header */

.page-header{

    text-align:center;

    margin-bottom:50px;

}

.page-header img{

    width:90px;

    margin-bottom:15px;

}

.page-header h2{

    color:#0d6efd;

    font-size:34px;

    margin-bottom:10px;

}

.page-header p{

    color:#6c757d;

}






/* Sidebar */

.sidebar{

    position:fixed;
    top:0;
    left:0;

    width:260px;
    height:100vh;

    background:#0d6efd;

    padding:25px;

    /* overflow-y:auto; */

    box-shadow:5px 0 20px rgba(0,0,0,.12);

}

.sidebar h2{

    color:#fff;
    text-align:center;
    margin-bottom:35px;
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
/* Form Boxes */

.col-md-6,
.col-md-12{
    /* position:relative;
    z-index:2; */
     /* text-align:center;
    justify-content:center; */
    margin:18px 0;
    /* margin-bottom:18px; */

}
    


.form-label{

    display:block;
    
    /* text-align:left;
    margin-left:200px; */
      
    margin-bottom:6px;

    font-weight:600;

    color:#2d3748;

}

.form-control,
.form-select{

   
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

.form-control:focus,
.form-select:focus{

    border-color:#0d6efd;

    box-shadow:0 0 0 .18rem rgba(13,110,253,.15);

}

/* File Input */

input[type="file"]{
    padding-top:16px;
} 
textarea.form-control{

    min-height:130px;

    resize:none;

}

/* Button */

.submit-btn{

    width:100%;
   
    height:55px;

    border:none;

    border-radius:12px;

    background:#0d6efd;

    color:white;

    font-size:18px;

    font-weight:600;

    transition:.3s;

}

.submit-btn:hover{

    background:#0b5ed7;

    transform:translateY(-2px);

}

/* Row Gap */

.row{
    /* row-gap:10px; */
    margin:0;
}

/* Mobile */

@media(max-width:768px){

    body{
        padding:20px;
    }

    .child-card{
        padding:30px 25px;
        border-radius:25px;
    }

    .page-header h2{
        font-size:30px;
    }

    .form-control,
    .form-select{
        height:56px;
    }
}

</style>


<div class="container">

<div class="child-card">

<div class="page-header">
    <img src="../assets/images/logo.png" width="80">
    <h2>Add Child Profile</h2>
    <p>Register your child for vaccination and healthcare services.</p>
</div>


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


<form action="" method="POST" enctype="multipart/form-data">
<div class="row">

<div class="col-md-6 mb-3">
<label class="form-label">Child Name</label>

<input
type="text"
name="name"
class="form-control"
required>

</div>




<div class="col-md-6 mb-3">
<label class="form-label">Parent Name</label>
<input
type="text"
class="form-control"
value="<?php echo $parent['name']; ?>"
readonly>
</div>

<div class="col-md-6 mb-3">

<label class="form-label">Gender</label>

<select
name="gender"
class="form-select"
required>

<option value="">Select Gender</option>
<option value="male">Male</option>
<option value="female">Female</option>
<option value="other">Other</option>

</select>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">Date of Birth</label>

<input
type="date"
name="dob"
class="form-control"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">Blood Group</label>

<input
type="text"
name="blood_group"
class="form-control"
placeholder="A+, B+, O+">

</div>

<div class="col-md-6 mb-3">
<label class="form-label">B-Form Number</label>
<input
type="text"
name="b_form_number"
class="form-control"
placeholder="Enter B-Form Number">
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Place of Birth</label>
<input
type="text"
name="place_of_birth"
class="form-control"
placeholder="Hospital or City Name">
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Weight at Birth (kg)</label>
<input
type="number"
name="weight_at_birth"
class="form-control"
placeholder="Enter weight">
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Emergency Contact</label>
<input
type="text"
name="emergency_contact"
class="form-control"
placeholder="03XXXXXXXXX">
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Child Photo</label>
<input
type="file"
name="child_photo"
class="form-control">
</div>

<div class="col-md-12 mb-3">

<label class="form-label">Address</label>

<textarea
name="address"
class="form-control"
rows="3"></textarea>

</div>

</div>

<button
type="submit"
name="add_child"
class="submit-btn">

Add Child

</button>

</form>

</div>

</div>