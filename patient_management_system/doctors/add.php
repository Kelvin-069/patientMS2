<?php include '../db.php';

if(isset($_POST['save'])){
$conn->query("INSERT INTO doctors(name,specialization,phone)
VALUES('$_POST[name]','$_POST[specialization]','$_POST[phone]')");
header("Location:index.php");
}
?>

<form method="POST" class="container mt-4">
<h3>Add Doctor</h3>

<input name="name" class="form-control mb-2" placeholder="Name">
<input name="specialization" class="form-control mb-2" placeholder="Specialization">
<input name="phone" class="form-control mb-2" placeholder="Phone">

<button name="save" class="btn btn-success">Save</button>
</form>