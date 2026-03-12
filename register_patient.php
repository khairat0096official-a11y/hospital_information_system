<?php
include 'config.php';

if(isset($_POST['save'])){
    $first = $_POST['first'];
    $last = $_POST['last'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $sql = "INSERT INTO patients 
    (first_name,last_name,gender,date_of_birth,phone,address)
    VALUES ('$first','$last','$gender','$dob','$phone','$address')";

    if($conn->query($sql)){
        $patient_id = $conn->insert_id;
        $success = "Patient Registered Successfully!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register Patient</title>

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
    width:500px;
    border-radius:10px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

h2{
    text-align:center;
    color:#0d47a1;
}

label{
    font-weight:500;
}

input, select{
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
    background:#e8f5e9;
    color:#2e7d32;
    padding:12px;
    border-radius:6px;
    margin-bottom:15px;
    text-align:center;
    font-weight:500;
}
.patient-id{
    background:#e3f2fd;
    color:#0d47a1;
    padding:10px;
    border-radius:6px;
    margin-top:8px;
    font-weight:bold;
}
</style>
</head>

<body>

<div class="navbar">
    <div>Hospital System</div>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="appointment.php">Appointments</a>
        <a href="billing.php">Billing</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">
<div class="card">

<h2>Register Patient</h2>

<?php if(isset($success)){ ?>
    <div class="success">
        <?php echo $success; ?>
        <div class="patient-id">
            Patient ID: <?php echo $patient_id; ?>
        </div>
    </div>
<?php } ?>

<form method="POST">

<label>First Name</label>
<input type="text" name="first" required>

<label>Last Name</label>
<input type="text" name="last" required>

<label>Gender</label>
<select name="gender" required>
    <option value="">Select Gender</option>
    <option value="Male">Male</option>
    <option value="Female">Female</option>
    <option value="Other">Other</option>
</select>

<label>Date of Birth</label>
<input type="date" name="dob">

<label>Phone</label>
<input type="text" name="phone">

<label>Address</label>
<input type="text" name="address">

<button name="save">Register Patient</button>

</form>

</div>
</div>

</body>
</html>