<?php
include 'session.php';

$result = mysqli_query($conn,"
SELECT
vaccines.name,
hospital_vaccines.quantity
FROM hospital_vaccines
JOIN vaccines
ON hospital_vaccines.vaccine_id = vaccines.id
WHERE hospital_vaccines.hospital_id='".$hospital['id']."'
");
?>
<!DOCTYPE html>
<html>
<head>

<title>Vaccine Stock</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h3>My Vaccine Stock</h3>

<table class="table table-bordered">

<thead>

<tr>

<th>Vaccine</th>
<th>Available Stock</th>

</tr>

</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['quantity']; ?></td>

</tr>

<?php } ?>

</tbody>

</table>
<a href="vaccination-stock.php">
    💉 Vaccine Stock
</a>
</div>


<div class="col-md-3">
    <a href="batch_history.php" class="btn btn-primary w-100">
        <i class="bi bi-clock-history"></i><br>
        Batch History
    </a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>