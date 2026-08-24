<?php
include 'session.php';

if (!isset($_GET['id'])) {
    header("Location: booking.php");
    exit();
}

$booking_id = (int)$_GET['id'];

// Get Booking Details
$getBooking = mysqli_query($conn, "
SELECT *
FROM bookings
WHERE id='$booking_id'
AND hospital_id='".$hospital['id']."'
");

if (mysqli_num_rows($getBooking) == 0) {
    echo "
    <script>
        alert('Booking not found.');
        window.location='booking.php';
    </script>
    ";
    exit();
}

$booking = mysqli_fetch_assoc($getBooking);

// Update Booking Status
mysqli_query($conn, "
UPDATE bookings
SET status='completed'
WHERE id='$booking_id'
");

// Update Child Vaccination Record
mysqli_query($conn, "
UPDATE child_vaccinations
SET
    status='completed',
    actual_date=CURDATE(),
    completed_date=CURDATE(),
    hospital_id='".$booking['hospital_id']."',
    remarks='".$booking['notes']."'
WHERE
    child_id='".$booking['child_id']."'
AND vaccine_id='".$booking['vaccine_id']."'
");

// Success Message
echo "
<script>
    alert('Vaccination Completed Successfully!');
    window.location='booking.php';
</script>
";
exit();
?>