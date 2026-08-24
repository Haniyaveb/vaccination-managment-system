<?php
session_start();

$page = "vaccines";

include("../config/db.php");
include("vaccine_logic.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Vaccine Availability</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="style.css">

</head>

<body>

<?php include("sidebar.php"); ?>

<div class="main-content">

<div class="container py-4">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2>💉 Vaccine Availability</h2>

<button
class="btn btn-primary"
data-bs-toggle="modal"
data-bs-target="#addModal">

+ Add Vaccine

</button>

</div>

<?php if(isset($_GET['added'])){ ?>

<div class="alert alert-success">
Vaccine Added Successfully.
</div>

<?php } ?>

<?php if(isset($_GET['edited'])){ ?>

<div class="alert alert-info">
Vaccine Updated Successfully.
</div>

<?php } ?>

<?php if(isset($_GET['exists'])){ ?>

<div class="alert alert-warning">
Vaccine Already Exists.
</div>

<?php } ?>

<?php if(isset($_GET['deleted'])){ ?>

<div class="alert alert-danger">
Vaccine Deleted Successfully.
</div>

<?php } ?>

<?php if(isset($_GET['updated'])){ ?>

<div class="alert alert-success">
Stock Updated Successfully.
</div>

<?php } ?>

<div class="card p-3 mb-4">

<form method="GET">

<div class="row">

<div class="col-md-4">

<input
type="text"
name="search"
class="form-control"
placeholder="Search Vaccine"
value="<?php echo $search; ?>">

</div>

<div class="col-md-2">

<button class="btn btn-dark w-100">

Search

</button>

</div>

<div class="col-md-2">

<a
href="vaccine-availability.php"
class="btn btn-secondary w-100">

Reset

</a>

</div>

</div>

</form>

</div>

<!-- ==========================
ADD VACCINE MODAL
========================== -->

<div class="modal fade" id="addModal" tabindex="-1">

<div class="modal-dialog modal-lg">

<div class="modal-content">

<form method="POST">

<div class="modal-header">

<h5 class="modal-title">

Add New Vaccine

</h5>

<button
type="button"
class="btn-close"
data-bs-dismiss="modal">
</button>

</div>

<div class="modal-body">

<div class="row">

<div class="col-md-6 mb-3">

<label>Vaccine Name</label>

<input
type="text"
name="name"
class="form-control"
required>

</div>

<div class="col-md-6 mb-3">

<label>Dose</label>

<input
type="text"
name="dose"
class="form-control"
required>

</div>

<div class="col-md-6 mb-3">

<label>Recommended Age (Months)</label>

<input
type="number"
name="age"
class="form-control"
required>

</div>

<div class="col-md-6 mb-3">

<label>Dose Number</label>

<input
type="number"
name="dose_number"
class="form-control"
required>

</div>

<div class="col-12">

<label>Description</label>

<textarea
name="description"
class="form-control"
rows="4"></textarea>

</div>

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
name="add_vaccine"
class="btn btn-primary">

Save Vaccine

</button>

</div>

</form>

</div>

</div>

</div>

<!-- ==========================
     ALL VACCINES
========================== -->

<div class="card">

<div class="card-header bg-primary text-white">

<h5 class="mb-0">

📋 All Vaccines

</h5>

</div>

<div class="card-body">

<div class="table-responsive">

<table class="table table-bordered table-hover align-middle">

<thead>

<tr>

<th>ID</th>
<th>Vaccine</th>
<th>Dose</th>
<th>Age</th>
<th>Dose No.</th>
<th>Stock</th>
<th width="230">Action</th>

</tr>

</thead>

<tbody>

<?php

if(mysqli_num_rows($query)>0)
{

while($row=mysqli_fetch_assoc($query))
{

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['dose']; ?></td>

<td><?php echo $row['age']; ?> Months</td>

<td><?php echo $row['dose_number']; ?></td>

<td>

<span class="badge bg-success">

<?php echo $row['stock']; ?>

</span>

</td>

<td>

<a
href="vaccine-availability.php?edit=<?php echo $row['id']; ?>"
class="btn btn-warning btn-sm">

Edit

</a>

<a
href="vaccine-availability.php?delete=<?php echo $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this vaccine?')">

Delete

</a>

<button
class="btn btn-info btn-sm"
data-bs-toggle="modal"
data-bs-target="#stockModal<?php echo $row['id']; ?>">

Stock

</button>

</td>

</tr>

<!-- ==========================
     STOCK MODAL
========================== -->

<div
class="modal fade"
id="stockModal<?php echo $row['id']; ?>"
tabindex="-1">

<div class="modal-dialog">

<div class="modal-content">

<form method="POST">

<div class="modal-header">

<h5 class="modal-title">

Update Stock

</h5>

<button
type="button"
class="btn-close"
data-bs-dismiss="modal">

</button>

</div>

<div class="modal-body">

<input
type="hidden"
name="vaccine_id"
value="<?php echo $row['id']; ?>">

<div class="mb-3">

<label>

Stock Quantity

</label>

<input
type="number"
name="stock"
class="form-control"
value="<?php echo $row['stock']; ?>"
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
name="update_stock"
class="btn btn-success">

Save Stock

</button>

</div>

</form>

</div>

</div>

</div>

<?php

}

}
else
{

?>

<tr>

<td colspan="7" class="text-center">

No Vaccine Found

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

<!-- ==========================
     EDIT VACCINE MODAL
========================== -->

<?php if($edit){ ?>

<div class="modal fade show"
     id="editModal"
     style="display:block;background:rgba(0,0,0,0.5);">

<div class="modal-dialog modal-lg">

<div class="modal-content">

<form method="POST">

<div class="modal-header">

<h5 class="modal-title">

✏️ Edit Vaccine

</h5>

<a href="vaccine-availability.php" class="btn-close"></a>

</div>

<div class="modal-body">

<input
type="hidden"
name="id"
value="<?php echo $edit['id']; ?>">

<div class="row">

<div class="col-md-6 mb-3">

<label class="form-label">

Vaccine Name

</label>

<input
type="text"
name="name"
class="form-control"
value="<?php echo htmlspecialchars($edit['name']); ?>"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">

Dose

</label>

<input
type="text"
name="dose"
class="form-control"
value="<?php echo htmlspecialchars($edit['dose']); ?>"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">

Recommended Age (Months)

</label>

<input
type="number"
name="age"
class="form-control"
value="<?php echo $edit['age']; ?>"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">

Dose Number

</label>

<input
type="number"
name="dose_number"
class="form-control"
value="<?php echo $edit['dose_number']; ?>"
required>

</div>

<div class="col-12">

<label class="form-label">

Description

</label>

<textarea
name="description"
class="form-control"
rows="4"><?php echo htmlspecialchars($edit['description']); ?></textarea>

</div>

</div>

</div>

<div class="modal-footer">

<a
href="vaccine-availability.php"
class="btn btn-secondary">

Cancel

</a>

<button
type="submit"
name="update_vaccine"
class="btn btn-primary">

Update Vaccine

</button>

</div>

</form>

</div>

</div>

</div>

<?php } ?>

</div> <!-- container -->

</div> <!-- main-content -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<?php if($edit){ ?>

<script>

window.addEventListener("load", function(){

    var editModal = new bootstrap.Modal(document.getElementById('editModal'));

    editModal.show();

});

</script>

<?php } ?>

</body>

</html>