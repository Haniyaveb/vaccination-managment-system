<div class="sidebar">

    <div class="hospital-name">

        <h5>
            <?php echo strtoupper($hospital_name); ?>
        </h5>

    </div>

    <?php if($page!="dashboard"){ ?>
        <a href="dashboard.php">
            🏠 Dashboard
        </a>
    <?php } ?>

    <a href="#"
       data-bs-toggle="modal"
       data-bs-target="#profileModal">
        👤 Profile
    </a>

    <?php if($page!="booking"){ ?>
        <a href="booking.php">
            📋 Booking Records
        </a>
    <?php } ?>

    <?php if($page!="record"){ ?>
        <a href="record.php">
            📄 Vaccination Records
        </a>
    <?php } ?>

    <?php if($page!="vaccines"){ ?>
        <a href="my-vaccines.php">
            💉 Vaccines
        </a>
    <?php } ?>

    <div class="logout">

        <a href="../authentication/logout.php">
            🚪 Logout
        </a>

    </div>

</div>