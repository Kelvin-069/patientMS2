<?php include 'db.php';

if(isset($_POST['login'])){
    $u=$_POST['username'];
    $p=$_POST['password'];

    $res=$conn->query("SELECT * FROM admins WHERE username='$u' AND password='$p'");

    if($res->num_rows>0){
        $_SESSION['admin']=$u;
        header("Location: dashboard.php");
    } else {
        echo "<script>alert('Invalid Login')</script>";
    }
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5 col-md-4">
<div class="card p-4">
<h3>Admin Login</h3>

<form method="POST">
<input name="username" class="form-control mb-2" placeholder="Username">
<input type="password" name="password" class="form-control mb-2" placeholder="Password">
<button name="login" class="btn btn-primary w-100">Login</button>
</form>

</div>
</div>