<?php include '../db.php';

$p=$conn->query("SELECT * FROM patients");

if(isset($_POST['save'])){
$conn->query("INSERT INTO medical_records(patient_id,diagnosis,treatment)
VALUES('$_POST[p]','$_POST[d]','$_POST[t]')");
header("Location:index.php");
}
?>

<form method="POST" class="container mt-4">
<h3>Add Record</h3>

<select name="p" class="form-control mb-2">
<?php while($row=$p->fetch_assoc()){ ?>
<option value="<?= $row['id'] ?>"><?= $row['name'] ?></option>
<?php } ?>
</select>

<textarea name="d" class="form-control mb-2" placeholder="Diagnosis"></textarea>
<textarea name="t" class="form-control mb-2" placeholder="Treatment"></textarea>

<button name="save" class="btn btn-success">Save</button>
</form>