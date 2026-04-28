<?php 
include '../db.php';

if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
}

$id = $_GET['id'];

// Fetch existing record
$res = $conn->query("SELECT * FROM medical_records WHERE id=$id");
$data = $res->fetch_assoc();

// Fetch patients
$patients = $conn->query("SELECT * FROM patients");

// Update logic
if(isset($_POST['update'])){
    $pid = $_POST['patient'];
    $diagnosis = $_POST['diagnosis'];
    $treatment = $_POST['treatment'];

    $conn->query("UPDATE medical_records SET
        patient_id='$pid',
        diagnosis='$diagnosis',
        treatment='$treatment'
        WHERE id=$id");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Medical Record</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">
<h3>Edit Medical Record</h3>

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

<!-- Diagnosis -->
<textarea name="diagnosis" class="form-control mb-2"><?= $data['diagnosis'] ?></textarea>

<!-- Treatment -->
<textarea name="treatment" class="form-control mb-2"><?= $data['treatment'] ?></textarea>

<button name="update" class="btn btn-primary">Update</button>

</form>

</div>

</body>
</html>