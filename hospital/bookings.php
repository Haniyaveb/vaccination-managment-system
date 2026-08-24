<?php
session_start();
include("../config/db.php");

// Hospital Login Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'hospital')
{
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Hospital Find
$getHospital = mysqli_query($conn,
"SELECT * FROM hospitals WHERE user_id='$user_id'");

$hospital = mysqli_fetch_assoc($getHospital);

$hospital_id = $hospital['id'];


// --------------------
// Status Update
// --------------------

if(isset($_GET['approve']))
{
    $id = $_GET['approve'];

    mysqli_query($conn,
    "UPDATE bookings SET status='approved' WHERE id='$id'");

    header("Location: bookings.php");
    exit();
}

if(isset($_GET['complete']))
{
    $id = $_GET['complete'];

    mysqli_query($conn,
    "UPDATE bookings SET status='completed' WHERE id='$id'");

    header("Location: bookings.php");
    exit();
}

if(isset($_GET['cancel']))
{
    $id = $_GET['cancel'];

    mysqli_query($conn,
    "UPDATE bookings SET status='cancelled' WHERE id='$id'");

    header("Location: bookings.php");
    exit();
}


// --------------------
// Booking List
// --------------------

$query = mysqli_query($conn,"
SELECT
bookings.*,
children.name AS child_name,
vaccines.name AS vaccine_name

FROM bookings

INNER JOIN children
ON bookings.child_id = children.id

INNER JOIN vaccines
ON bookings.vaccine_id = vaccines.id

WHERE bookings.hospital_id='$hospital_id'

ORDER BY bookings.booking_date ASC
");
?>

<!DOCTYPE html>
<html>
<head>

    <title>Hospital Bookings</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body style="background:#f4f6f9;">

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="fw-bold text-primary">
            Booking Requests
        </h2>

        <a href="dashboard.php" class="btn btn-dark">
            ← Dashboard
        </a>

    </div>

    <div class="card shadow border-0">

        <div class="card-body">

            <table class="table table-hover align-middle">

                <thead class="table-primary">

                <tr>

                    <th>ID</th>
                    <th>Child</th>
                    <th>Vaccine</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Notes</th>
                    <th>Action</th>

                </tr>

                </thead>

                <tbody>

                <?php

                if(mysqli_num_rows($query) > 0)
                {

                    while($row = mysqli_fetch_assoc($query))
                    {

                ?>

                    <tr>

                        <td><?php echo $row['id']; ?></td>

                        <td><?php echo $row['child_name']; ?></td>

                        <td><?php echo $row['vaccine_name']; ?></td>

                        <td><?php echo $row['booking_date']; ?></td>

                        <td>

                        <?php

                        if($row['status']=="pending")
                        {
                            echo "<span class='badge bg-warning text-dark'>Pending</span>";
                        }
                        elseif($row['status']=="approved")
                        {
                            echo "<span class='badge bg-primary'>Approved</span>";
                        }
                        elseif($row['status']=="completed")
                        {
                            echo "<span class='badge bg-success'>Completed</span>";
                        }
                        else
                        {
                            echo "<span class='badge bg-danger'>Cancelled</span>";
                        }

                        ?>

                        </td>

                        <td>

                            <?php echo $row['notes']; ?>

                        </td>

                        <td>

                        <?php

                        if($row['status']=="pending")
                        {

                        ?>

                            <a href="?approve=<?php echo $row['id']; ?>"
                               class="btn btn-success btn-sm">
                                Approve
                            </a>

                            <a href="?cancel=<?php echo $row['id']; ?>"
                               class="btn btn-danger btn-sm">
                                Cancel
                            </a>

                        <?php

                        }
                        elseif($row['status']=="approved")
                        {

                        ?>

                            <a href="?complete=<?php echo $row['id']; ?>"
                               class="btn btn-primary btn-sm">
                                Complete
                            </a>

                        <?php

                        }
                        else
                        {
                            echo "-";
                        }

                        ?>

                        </td>

                    </tr>

                <?php

                    }

                }
                else
                {

                ?>

                    <tr>

                        <td colspan="7" class="text-center text-muted">

                            No Booking Requests Found

                        </td>

                    </tr>

                <?php

                }

                ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>