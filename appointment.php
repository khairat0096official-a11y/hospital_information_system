<?php
include 'config.php';

if(isset($_POST['book'])){

    $patient = $_POST['patient'];
    $doctor = $_POST['doctor'];
    $date = $_POST['date'];

    $sql = "INSERT INTO appointments
    (patient_id,doctor_id,appointment_date,status)
    VALUES ('$patient','$doctor','$date','Scheduled')";

    if($conn->query($sql)){
        $message = "Appointment Booked Successfully";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Appointments - Hospital System</title>

<style>
body{
    margin:0;
    font-family:Segoe UI;
    background:#f4f9ff;
}

/* NAVBAR */
.navbar{
    background:#0d47a1;
    padding:15px 30px;
    color:white;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.navbar a{
    color:white;
    text-decoration:none;
    margin-left:20px;
    font-weight:500;
}
.navbar a:hover{
    text-decoration:underline;
}

/* CONTAINER */
.container{
    padding:40px;
    display:flex;
    justify-content:center;
}

/* CARD */
.card{
    background:white;
    padding:30px;
    width:450px;
    border-radius:10px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

/* FORM */
h2{
    text-align:center;
    color:#0d47a1;
}

label{
    font-weight:500;
}

input{
    width:100%;
    padding:10px;
    margin:10px 0;
    border-radius:6px;
    border:1px solid #ccc;
}

button{
    width:100%;
    padding:10px;
    background:#0d47a1;
    color:white;
    border:none;
    border-radius:6px;
    cursor:pointer;
    font-size:15px;
}

button:hover{
    background:#1565c0;
}

.success{
    background:#e3f2fd;
    color:#0d47a1;
    padding:10px;
    border-radius:6px;
    margin-bottom:10px;
    text-align:center;
}
</style>

</head>
<body>

<div class="navbar">
    <div>Hospital Appointment System</div>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="appointment.php">Appointments</a>
        <a href="billing.php">Billing</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">
<div class="card">

<h2>Book Appointment</h2>

<?php if(isset($message)){ ?>
    <div class="success"><?php echo $message; ?></div>
<?php } ?>

<form method="POST">
    
    <label>Patient ID</label>
    <input type="number" name="patient" required>

    <label>Doctor ID</label>
    <input type="number" name="doctor" required>

    <label>Appointment Date</label>
    <input type="datetime-local" name="date" required>

    <button name="book">Book Appointment</button>
</form>

</div>
</div>

</body>
</html>