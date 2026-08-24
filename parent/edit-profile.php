
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Profile - VaxCare</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

body{
    background: linear-gradient(135deg,#eef4ff,#f8f9fa);
    min-height:100vh;
    font-family: Arial, sans-serif;
}

.profile-card{
    max-width:900px;
    margin:50px auto;
    background:white;
    border-radius:25px;
    padding:40px;
    box-shadow:0 15px 40px rgba(0,0,0,0.12);
}

.profile-header{
    background:linear-gradient(135deg,#0d6efd,#4ea5ff);
    color:white;
    padding:30px;
    border-radius:20px;
    text-align:center;
    margin-bottom:30px;
}

.profile-img{
    width:120px;
    height:120px;
    border-radius:50%;
    object-fit:cover;
    border:5px solid white;
    margin-bottom:15px;
}

.form-label{
    font-weight:600;
    color:#444;
}

.form-control{
    border-radius:12px;
    height:55px;
}

.form-control:focus{
    border-color:#0d6efd;
    box-shadow:0 0 10px rgba(13,110,253,0.25);
}

.section-title{
    color:#0d6efd;
    font-weight:bold;
    margin-bottom:20px;
}

.save-btn{
    width:100%;
    padding:15px;
    border-radius:12px;
    font-size:18px;
    font-weight:bold;
}

</style>
</head>

<body>

<div class="container">

<div class="profile-card">

    <div class="profile-header">

        <img src="../assets/images/profile.jpg"
             class="profile-img">

        <h2>
            <i class="bi bi-person-circle"></i>
            Edit Profile
        </h2>

        <p class="mb-0">
            Update your personal information and account details.
        </p>

    </div>

    <form>

        <h4 class="section-title">
            Personal Information
        </h4>

        <div class="row">

            <div class="col-md-6 mb-4">
                <label class="form-label">
                    Full Name
                </label>

                <input type="text"
                       class="form-control"
                       value="">
            </div>

            <div class="col-md-6 mb-4">
                <label class="form-label">
                    Email Address
                </label>

                <input type="email"
                       class="form-control"
                       value="">
            </div>

            <div class="col-md-6 mb-4">
                <label class="form-label">
                    Phone Number
                </label>

                <input type="text"
                       class="form-control"
                       value="+92 300 1234567">
            </div>

            <div class="col-md-6 mb-4">
                <label class="form-label">
                    Address
                </label>

                <input type="text"
                       class="form-control"
                       value="Karachi, Pakistan">
            </div>

        </div>

        <h4 class="section-title">
            Change Password
        </h4>

        <div class="mb-4">
            <label class="form-label">
                Current Password
            </label>

            <input type="password"
                   class="form-control">
        </div>

        <div class="mb-4">
            <label class="form-label">
                New Password
            </label>

            <input type="password"
                   class="form-control">
        </div>

        <div class="mb-4">
            <label class="form-label">
                Confirm Password
            </label>

            <input type="password"
                   class="form-control">
        </div>

        <button class="btn btn-primary save-btn">
            <i class="bi bi-save-fill"></i>
            Save Changes
        </button>

    </form>

</div>

</div>

</body>
</html>
```
