<?php include '../db.php';

$id=$_GET['id'];
$row=$conn->query("SELECT * FROM patients WHERE id=$id")->fetch_assoc();

if(isset($_POST['update'])){
$conn->query("UPDATE patients SET
name='$_POST[name]',
age='$_POST[age]',
gender='$_POST[gender]',
phone='$_POST[phone]'
WHERE id=$id");

header("Location:index.php");
}
?>

<form method="POST" class="container mt-4">
<h3>Edit Patient</h3>

<input name="name" value="<?= $row['name'] ?>" class="form-control mb-2">
<input name="age" value="<?= $row['age'] ?>" class="form-control mb-2">

<select name="gender" class="form-control mb-2">
<option <?= $row['gender']=='Male'?'selected':'' ?>>Male</option>
<option <?= $row['gender']=='Female'?'selected':'' ?>>Female</option>
</select>

<input name="phone" value="<?= $row['phone'] ?>" class="form-control mb-2">

<button name="update" class="btn btn-primary">Update</button>
</form>