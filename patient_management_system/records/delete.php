<?php 
include '../db.php';

$id = $_GET['id'];

$conn->query("DELETE FROM medical_records WHERE id=$id");

header("Location: index.php");
?>