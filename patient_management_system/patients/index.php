<?php include '../db.php'; include '../layout.php'; ?>

<h3 class="mb-3">Patients</h3>

<a href="add.php" class="btn btn-success mb-3">
<i class="bi bi-plus-circle"></i> Add Patient
</a>

<div class="card p-3 shadow-sm">
<table class="table table-hover">

<tr class="table-dark">
<th>ID</th>
<th>Name</th>
<th>Age</th>
<th>Gender</th>
<th>Phone</th>
<th>Action</th>
</tr>

<?php
$res=$conn->query("SELECT * FROM patients");
while($row=$res->fetch_assoc()){
?>

<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['name'] ?></td>
<td><?= $row['age'] ?></td>
<td><?= $row['gender'] ?></td>
<td><?= $row['phone'] ?></td>
<td>
<a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">
<i class="bi bi-pencil"></i>
</a>

<a href="delete.php?id=<?= $row['id'] ?>" 
onclick="return confirm('Delete?')" 
class="btn btn-danger btn-sm">
<i class="bi bi-trash"></i>
</a>
</td>
</tr>

<?php } ?>

</table>
</div>

<?php include '../footer.php'; ?>