<?php
if(!isset($_SESSION['admin'])){
    header("Location: /patient_management_system/login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Patient Management System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
    background: #f4f6f9;
}

.sidebar {
    height: 100vh;
    background: #1e293b;
    color: white;
    position: fixed;
    width: 220px;
}

.sidebar a {
    color: #cbd5e1;
    display: block;
    padding: 12px;
    text-decoration: none;
}

.sidebar a:hover {
    background: #334155;
    color: white;
}

.content {
    margin-left: 220px;
    padding: 20px;
}

.card-box {
    border-radius: 12px;
    color: white;
    padding: 20px;
}
</style>
</head>

<body>

<div class="sidebar">
    <h4 class="text-center py-3">🏥 PMS</h4>

    <a href="/patient_management_system/dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="/patient_management_system/patients/index.php"><i class="bi bi-people"></i> Patients</a>
    <a href="/patient_management_system/doctors/index.php"><i class="bi bi-person-badge"></i> Doctors</a>
    <a href="/patient_management_system/appointments/index.php"><i class="bi bi-calendar-check"></i> Appointments</a>
    <a href="/patient_management_system/records/index.php"><i class="bi bi-file-medical"></i> Records</a>
    <a href="/patient_management_system/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="content">
