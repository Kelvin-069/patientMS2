<?php include '../db.php';

$id=$_GET['id'];
$row=$conn->query("SELECT * FROM doctors WHERE id=$id")->fetch_assoc();

if(isset($_POST['update'])){
$conn->query("UPDATE doctors SET
name='$_POST[name]',
specialization='$_POST[specialization]',
phone='$_POST[phone]'
WHERE id=$id");

header("Location:index.php");
}
?>

<form method="POST" class="container mt-4">
<h3>Edit Doctor</h3>

<input name="name" value="<?= $row['name'] ?>" class="form-control mb-2">
<input name="specialization" value="<?= $row['specialization'] ?>" class="form-control mb-2">
<input name="phone" value="<?= $row['phone'] ?>" class="form-control mb-2">

<button name="update" class="btn btn-primary">Update</button>
</form>
</div>
</body>
</html>