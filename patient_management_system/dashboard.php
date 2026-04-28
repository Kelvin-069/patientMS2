<?php include 'db.php'; include 'layout.php'; ?>

<?php
$p=$conn->query("SELECT COUNT(*) as t FROM patients")->fetch_assoc();
$d=$conn->query("SELECT COUNT(*) as t FROM doctors")->fetch_assoc();
$a=$conn->query("SELECT COUNT(*) as t FROM appointments")->fetch_assoc();
?>

<h2 class="mb-4">Dashboard</h2>

<div class="row">

<div class="col-md-4">
<div class="card-box bg-primary">
<h5>Total Patients</h5>
<h2><?= $p['t'] ?></h2>
</div>
</div>

<div class="col-md-4">
<div class="card-box bg-success">
<h5>Total Doctors</h5>
<h2><?= $d['t'] ?></h2>
</div>
</div>

<div class="col-md-4">
<div class="card-box bg-warning">
<h5>Appointments</h5>
<h2><?= $a['t'] ?></h2>
</div>
</div>

</div>

<?php include 'footer.php'; ?>