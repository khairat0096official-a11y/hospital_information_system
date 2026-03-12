<?php
include 'config.php';
if(!isset($_SESSION['user'])){
    header("Location: login.php");
}
$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>

<style>
body{margin:0;font-family:Segoe UI;background:#f4f9ff;}
.navbar{
    background:#0d47a1;
    padding:15px 30px;
    color:white;
    display:flex;
    justify-content:space-between;
}
.navbar a{
    color:white;
    text-decoration:none;
    margin-left:20px;
}
.container{padding:40px;}
.card{
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    margin-bottom:20px;
}
</style>

</head>
<body>

<div class="navbar">
<div>Welcome <?php echo $user['name']; ?> (<?php echo $user['role']; ?>)</div>
<div>
<a href="register_patient.php">Patients</a>
<a href="appointment.php">Appointments</a>
<a href="billing.php">Billing</a>
<a href="logout.php">Logout</a>
</div>
</div>

<div class="container">

<div class="card">
<h3>Hospital Dashboard</h3>
<p>Manage patients, appointments and billing easily.</p>
</div>

</div>

</body>
</html>