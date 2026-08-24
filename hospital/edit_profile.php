<?php
include 'session.php';

$message = '';

if(isset($_POST['update_profile']))
{
    $name    = mysqli_real_escape_string($conn,$_POST['name']);
    $email   = mysqli_real_escape_string($conn,$_POST['email']);
    $contact = mysqli_real_escape_string($conn,$_POST['contact']);
    $city    = mysqli_real_escape_string($conn,$_POST['city']);
    $address = mysqli_real_escape_string($conn,$_POST['address']);

    mysqli_query($conn,"
    UPDATE users
    SET
    name='$name',
    email='$email',
    phone='$contact'
    WHERE id='$user_id'
    ");

    mysqli_query($conn,"
    UPDATE hospitals
    SET
    name='$name',
    contact='$contact',
    city='$city',
    address='$address'
    WHERE user_id='$user_id'
    ");

    $_SESSION['name'] = $name;

    $message = "Profile updated successfully.";

    $user['name'] = $name;
    $user['email'] = $email;

    $hospital['name'] = $name;
    $hospital['contact'] = $contact;
    $hospital['city'] = $city;
    $hospital['address'] = $address;
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Profile</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="hospital.css">

</head>
<body>

<div class="sidebar">

    <div class="hospital-name">
        <h5>
            <?php echo strtoupper($hospital_name); ?>
        </h5>
    </div>

    <a href="#" data-bs-toggle="modal" data-bs-target="#profileModal">
        👤 Profile
    </a>

    <a href="booking.php">
        📋 Booking Records
    </a>

    <a href="record.php">
        📄 Vaccination Records
    </a>

    <a href="vaccine_stock.php">
        💉 Vaccine Stock
    </a>

    <a href="logout.php">
        🚪 Logout
    </a>

</div>

<div class="main-content">

    <div class="container-fluid">

        <div class="row justify-content-center">

            <div class="col-lg-8">

                <div class="card shadow border-0">

                    <div class="card-header bg-primary text-white p-4">

                        <h3 class="mb-0">
                            ✏️ Edit Hospital Profile
                        </h3>

                    </div>

                    <div class="card-body p-4">

                        <?php if($message){ ?>

                            <div class="alert alert-success">
                                <?php echo $message; ?>
                            </div>

                        <?php } ?>

                        <form method="POST">

                            <div class="row">

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Hospital Name
                                    </label>

                                    <input
                                    type="text"
                                    name="name"
                                    class="form-control"
                                    value="<?php echo $hospital['name']; ?>"
                                    required>

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Email
                                    </label>

                                    <input
                                    type="email"
                                    name="email"
                                    class="form-control"
                                    value="<?php echo $user['email']; ?>"
                                    required>

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Phone Number
                                    </label>

                                    <input
                                    type="text"
                                    name="contact"
                                    class="form-control"
                                    value="<?php echo $hospital['contact']; ?>">

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        City
                                    </label>

                                    <input
                                    type="text"
                                    name="city"
                                    class="form-control"
                                    value="<?php echo $hospital['city']; ?>">

                                </div>

                                <div class="col-12 mb-4">

                                    <label class="form-label">
                                        Address
                                    </label>

                                    <textarea
                                    name="address"
                                    class="form-control"
                                    rows="4"><?php echo $hospital['address']; ?></textarea>

                                </div>

                            </div>

                            <div class="d-flex gap-2">

                                <button
                                type="submit"
                                name="update_profile"
                                class="btn btn-primary">

                                    Save Changes

                                </button>

                                <a href="dashboard.php"
                                   class="btn btn-secondary">

                                   Back

                                </a>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>