<?php include '../db.php';

if(isset($_POST['save'])){
    $conn->query("INSERT INTO patients(name,age,gender,phone)
    VALUES('$_POST[name]','$_POST[age]','$_POST[gender]','$_POST[phone]')");
    header("Location:index.php");
}
?>

<form method="POST" class="container mt-4">
<h3>Add Patient</h3>

<input name="name" class="form-control mb-2" placeholder="Name">
<input name="age" class="form-control mb-2" placeholder="Age">

<select name="gender" class="form-control mb-2">
<option>Male</option>
<option>Female</option>
</select>

<input name="phone" class="form-control mb-2" placeholder="Phone">

<button name="save" class="btn btn-success">Save</button>
</form>