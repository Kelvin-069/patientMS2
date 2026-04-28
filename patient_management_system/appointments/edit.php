<?php 
include '../db.php';

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
}

$id = $_GET['id'];

// Fetch current appointment
$res = $conn->query("SELECT * FROM appointments WHERE id=$id");
$data = $res->fetch_assoc();

// Fetch patients & doctors
$patients = $conn->query("SELECT * FROM patients");
$doctors = $conn->query("SELECT * FROM doctors");

// Update logic
if(isset($_POST['update'])){
    $pid = $_POST['patient'];
    $did = $_POST['doctor'];
    $date = $_POST['date'];

    $conn->query("UPDATE appointments SET 
        patient_id='$pid',
        doctor_id='$did',
        appointment_date='$date'
        WHERE id=$id");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Appointment</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">
<h3>Edit Appointment</h3>

<form method="POST">

<!-- Patient -->
<select name="patient" class="form-control mb-2">
<?php while($p = $patients->fetch_assoc()){ ?>
<option value="<?= $p['id'] ?>" 
<?= $p['id']==$data['patient_id'] ? 'selected' : '' ?>>
<?= $p['name'] ?>
</option>
<?php } ?>
</select>

<!-- Doctor -->
<select name="doctor" class="form-control mb-2">
<?php while($d = $doctors->fetch_assoc()){ ?>
<option value="<?= $d['id'] ?>" 
<?= $d['id']==$data['doctor_id'] ? 'selected' : '' ?>>
<?= $d['name'] ?>
</option>
<?php } ?>
</select>

<!-- Date -->
<input type="date" name="date" 
value="<?= $data['appointment_date'] ?>" 
class="form-control mb-2">

<button name="update" class="btn btn-primary">Update</button>

</form>

</div>

</body>
</html>