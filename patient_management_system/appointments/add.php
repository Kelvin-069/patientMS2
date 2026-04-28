<?php include '../db.php';

$p=$conn->query("SELECT * FROM patients");
$d=$conn->query("SELECT * FROM doctors");

if(isset($_POST['save'])){
$conn->query("INSERT INTO appointments(patient_id,doctor_id,appointment_date)
VALUES('$_POST[p]','$_POST[d]','$_POST[date]')");
header("Location:index.php");
}
?>

<form method="POST" class="container mt-4">
<h3>Add Appointment</h3>

<select name="p" class="form-control mb-2">
<?php while($row=$p->fetch_assoc()){ ?>
<option value="<?= $row['id'] ?>"><?= $row['name'] ?></option>
<?php } ?>
</select>

<select name="d" class="form-control mb-2">
<?php while($row=$d->fetch_assoc()){ ?>
<option value="<?= $row['id'] ?>"><?= $row['name'] ?></option>
<?php } ?>
</select>

<input type="date" name="date" class="form-control mb-2">

<button name="save" class="btn btn-success">Save</button>
</form>