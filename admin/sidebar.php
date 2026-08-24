<?php

// Hospital Registration Pending Requests
$requestQuery = mysqli_query($conn,"
SELECT COUNT(*) AS total
FROM hospital_requests
WHERE status='pending'
");

$requestCount = 0;

if($requestQuery){
    $data = mysqli_fetch_assoc($requestQuery);
    $requestCount = $data['total'];
}


// Vaccine Restock Pending Requests
$vaccineQuery = mysqli_query($conn,"
SELECT COUNT(*) AS total
FROM restock_requests
WHERE status='pending'
");

$vaccineCount = 0;

if($vaccineQuery){
    $data = mysqli_fetch_assoc($vaccineQuery);
    $vaccineCount = $data['total'];
}

?>

<div class="sidebar">

    <h3>Admin Panel</h3>

    <?php if($page!="dashboard"){ ?>
        <a href="dashboard.php">
            📊 Dashboard
        </a>
    <?php } ?>

    <?php if($page!="profile"){ ?>
        <a href="profile.php">
            👤 Profile
        </a>
    <?php } ?>

    <?php if($page!="hospitals"){ ?>

        <a href="manage-hospitals.php">

            🏥 Hospitals

            <?php if($requestCount > 0){ ?>

                <span class="badge bg-danger ms-2">
                    <?php echo $requestCount; ?>
                </span>

            <?php } ?>

        </a>

    <?php } ?>

    <?php if($page!="parents"){ ?>
        <a href="manage-parents.php">
            👨 Parents
        </a>
    <?php } ?>    



    <?php if($page!="vaccines"){ ?>
        <a href="vaccine-availability.php">
            💉 Vaccines
        </a>
    <?php } ?>

    <?php if($page!="vaccine_requests"){ ?>

        <a href="vaccine_restock_request.php">

            📦 Vaccine Requests

            <?php if($vaccineCount > 0){ ?>

                <span class="badge bg-danger ms-2">
                    <?php echo $vaccineCount; ?>
                </span>

            <?php } ?>

        </a>

    <?php } ?>

    <?php if($page!="bookings"){ ?>
        <a href="view-bookings.php">
            📋 Bookings
        </a>
    <?php } ?>

    <?php if($page!="records"){ ?>
        <a href="completed-records.php">
            📑 Completed Records
        </a>
    <?php } ?>

    <?php if($page!="reports"){ ?>
        <a href="reports.php">
            📑 Reports
        </a>
    <?php } ?>

    <div class="logout">

        <a href="../authentication/logout.php">
            🚪 Logout
        </a>

    </div>

</div>