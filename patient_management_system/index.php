<?php session_start(); ?>

<!DOCTYPE html>
<html>
<head>
<title>Patient Management System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container text-center mt-5">
<h1>🏥 Patient Management System</h1>
<p class="lead">Manage Patients, Doctors, Appointments & Records</p>

<?php if(isset($_SESSION['admin'])){ ?>
    <a href="dashboard.php" class="btn btn-success">Go to Dashboard</a>
<?php } else { ?>
    <a href="login.php" class="btn btn-primary">Admin Login</a>
<?php } ?>

</div>

</body>
</html>
</div>
</body>
</html>