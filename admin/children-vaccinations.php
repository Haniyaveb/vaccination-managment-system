<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include '../config/db.php';

// Admin check

$children = $conn->query("
SELECT id, name
FROM children
ORDER BY name
");

$vaccines = $conn->query("
SELECT id, name
FROM vaccines
ORDER BY name
");

$hospitals = $conn->query("
SELECT id, name
FROM hospitals
ORDER BY name
");

if(isset($_POST['add'])){

    $child_id = (int)$_POST['child_id'];
    $vaccine_id = (int)$_POST['vaccine_id'];
    $hospital_id = (int)$_POST['hospital_id'];
    $vaccination_date = $_POST['vaccination_date'];
    $status = $_POST['status'];

    $conn->query("
    INSERT INTO child_vaccinations
    (child_id, vaccine_id, hospital_id, vaccination_date, status)
    VALUES
    ('$child_id','$vaccine_id','$hospital_id','$vaccination_date','$status')
    ");

    header("Location: child-vaccinations.php?added=1");
    exit();
}
?>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f6f9;
    font-family: Arial, sans-serif;
}

.card{
    border:none;
    border-radius:12px;
    box-shadow:0 2px 8px rgba(0,0,0,0.08);
}

.table thead{
    background:#198754;
    color:#fff;
}

.btn{
    border-radius:8px;
}

.form-control,
.form-select{
    border-radius:8px;
}

h2,h4{
    font-weight:600;
}

.alert{
    border-radius:8px;
}

.container{
    max-width:1200px;
}
</style>
<div class="card p-4 mb-4">

<h4>Add Vaccination</h4>

<form method="POST" class="row g-3">

<div class="col-md-4">
<label>Child</label>

<select name="child_id" class="form-select" required>

<option value="">Select Child</option>

<?php while($c = $children->fetch_assoc()){ ?>

<option value="<?php echo $c['id']; ?>">
<?php echo $c['name']; ?>
</option>

<?php } ?>

</select>
</div>

<div class="col-md-4">
<label>Vaccine</label>

<select name="vaccine_id" class="form-select" required>

<option value="">Select Vaccine</option>

<?php while($v = $vaccines->fetch_assoc()){ ?>

<option value="<?php echo $v['id']; ?>">
<?php echo $v['name']; ?>
</option>

<?php } ?>

</select>
</div>

<div class="col-md-4">
<label>Hospital</label>

<select name="hospital_id" class="form-select" required>

<option value="">Select Hospital</option>

<?php while($h = $hospitals->fetch_assoc()){ ?>

<option value="<?php echo $h['id']; ?>">
<?php echo $h['name']; ?>
</option>

<?php } ?>

</select>
</div>

<div class="col-md-6">
<label>Vaccination Date</label>

<input
type="date"
name="vaccination_date"
class="form-control"
required>
</div>

<div class="col-md-6">
<label>Status</label>

<select name="status" class="form-select">

<option value="Completed">Completed</option>
<option value="Pending">Pending</option>

</select>
</div>

<div class="col-12">

<button
type="submit"
name="add"
class="btn btn-success">

Save Vaccination

</button>

</div>

</form>

</div>