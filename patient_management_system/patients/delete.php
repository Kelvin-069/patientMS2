<?php include '../db.php';

$conn->query("DELETE FROM patients WHERE id=".$_GET['id']);
header("Location:index.php");
?>