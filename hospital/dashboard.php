<?php
include 'session.php';
$page = "dashboard";

//  header('Location: ../login.php'); 

$totalBookings = mysqli_fetch_assoc(
mysqli_query($conn,"
SELECT COUNT(*) as total
FROM bookings
WHERE hospital_id='".$hospital['id']."'
")
);

$pendingBookings = mysqli_fetch_assoc(
mysqli_query($conn,"
SELECT COUNT(*) as total
FROM bookings
WHERE hospital_id='".$hospital['id']."'
AND status='pending'
")
);

$completedBookings = mysqli_fetch_assoc(
mysqli_query($conn,"
SELECT COUNT(*) as total
FROM bookings
WHERE hospital_id='".$hospital['id']."'
AND status='completed'
")
);

$todayBookings = mysqli_fetch_assoc(
mysqli_query($conn,"
SELECT COUNT(*) as total
FROM bookings
WHERE hospital_id='".$hospital['id']."'
AND booking_date = CURDATE()
")
);
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Hospital Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="hospital.css">

</head>
<body>

<?php include("sidebar.php"); ?>

<div class="main-content">

    <div class="top-header">

        <div>

            <h2>
                Hospital Dashboard
            </h2>

            <p class="text-muted">
                Welcome, <?php echo $hospital_name; ?>
            </p>

        </div>

    </div>

    <div class="row g-4">

        <div class="col-md-3">

            <div class="card card-box total-card">

                <div class="card-body text-center">

                    <h2>
                        <?php echo $totalBookings['total']; ?>
                    </h2>

                    <p>Total Bookings</p>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card card-box pending-card">

                <div class="card-body text-center">

                    <h2>
                        <?php echo $pendingBookings['total']; ?>
                    </h2>

                    <p>Pending</p>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card card-box completed-card">

                <div class="card-body text-center">

                    <h2>
                        <?php echo $completedBookings['total']; ?>
                    </h2>

                    <p>Completed</p>

                </div>

            </div>

        </div>

        <div class="col-md-3">

            <div class="card card-box today-card">

                <div class="card-body text-center">

                    <h2>
                        <?php echo $todayBookings['total']; ?>
                    </h2>

                    <p>Today's Bookings</p>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- PROFILE MODAL -->

<div class="modal fade" id="profileModal" tabindex="-1">

    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">

        <div class="modal-content profile-modal">

            <div class="modal-header">

                <h5 class="modal-title">
                    Hospital Profile
                </h5>

                <button
                type="button"
                class="btn-close"
                data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body">

                <div class="text-center">

                    <div class="profile-avatar">
                        🏥
                    </div>

                    <h4 class="mt-3 mb-2">
                        <?php echo $hospital['name'] ?? 'Hospital'; ?>
                    </h4>

                    <span class="badge bg-success">
                        Active Hospital
                    </span>

                </div>

                <div class="profile-info mt-4">

                    <div class="info-item">

                        <strong>📧 Email</strong>

                        <p>
                            <?php echo $user['email'] ?? 'Not Available'; ?>
                        </p>

                    </div>

                    <div class="info-item">

                        <strong>📱 Phone</strong>

                        <p>
                            <?php echo $hospital['contact'] ?? 'Not Added'; ?>
                        </p>

                    </div>

                    <div class="info-item">

                        <strong>🌍 City</strong>

                        <p>
                            <?php echo !empty($hospital['city']) ? $hospital['city'] : 'Not Added'; ?>
                        </p>

                    </div>

                    <div class="info-item">

                        <strong>📍 Address</strong>

                        <p>
                            <?php echo !empty($hospital['address']) ? $hospital['address'] : 'Not Added'; ?>
                        </p>

                    </div>

                </div>

            </div>

            <div class="modal-footer">

                <a href="edit_profile.php"
                   class="btn btn-primary">
                    ✏️ Edit Profile
                </a>

                <a href="change_password.php"
                   class="btn btn-outline-dark">
                    🔑 Change Password
                </a>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>