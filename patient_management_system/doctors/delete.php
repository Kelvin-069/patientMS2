<?php include '../db.php';

$conn->query("DELETE FROM doctors WHERE id=".$_GET['id']);
header("Location:index.php");
?>