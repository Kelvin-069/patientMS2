<?php 
include '../db.php'; 
include '../layout.php'; 
?>

<h3 class="mb-3">Medical Records</h3>

<a href="add.php" class="btn btn-success mb-3">
<i class="bi bi-plus-circle"></i> Add Record
</a>

<div class="card shadow-sm p-3">
<table class="table table-hover">

<tr class="table-dark">
<th>ID</th>
<th>Patient</th>
<th>Diagnosis</th>
<th>Treatment</th>
<th>Action</th>
</tr>

<?php
$res=$conn->query("SELECT r.*,p.name 
FROM medical_records r
JOIN patients p ON r.patient_id=p.id");

while($row=$res->fetch_assoc()){
?>

<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['name'] ?></td>
<td><?= $row['diagnosis'] ?></td>
<td><?= $row['treatment'] ?></td>
<td>

<a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">
<i class="bi bi-pencil"></i>
</a>

<a href="delete.php?id=<?= $row['id'] ?>" 
onclick="return confirm('Delete this record?')" 
class="btn btn-danger btn-sm">
<i class="bi bi-trash"></i>
</a>

</td>
</tr>

<?php } ?>

</table>
</div>

<?php include '../footer.php'; ?>