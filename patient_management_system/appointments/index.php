<?php 
include '../db.php'; 
include '../layout.php'; 
?>

<h3 class="mb-3">Appointments</h3>

<a href="add.php" class="btn btn-success mb-3">
<i class="bi bi-plus-circle"></i> Add Appointment
</a>

<div class="card shadow-sm p-3">
<table class="table table-hover">

<tr class="table-dark">
<th>ID</th>
<th>Patient</th>
<th>Doctor</th>
<th>Date</th>
<th>Action</th>
</tr>

<?php
$res=$conn->query("SELECT a.*,p.name as pname,d.name as dname 
FROM appointments a
JOIN patients p ON a.patient_id=p.id
JOIN doctors d ON a.doctor_id=d.id");

while($row=$res->fetch_assoc()){
?>

<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['pname'] ?></td>
<td><?= $row['dname'] ?></td>
<td><?= $row['appointment_date'] ?></td>
<td>

<a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">
<i class="bi bi-pencil"></i>
</a>

<a href="delete.php?id=<?= $row['id'] ?>" 
onclick="return confirm('Delete this appointment?')" 
class="btn btn-danger btn-sm">
<i class="bi bi-trash"></i>
</a>

</td>
</tr>

<?php } ?>

</table>
</div>

<?php include '../footer.php'; ?>