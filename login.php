<?php    
include 'config.php';    


$error = ""; 

if(isset($_POST['login'])){    
    $email = $_POST['email'];    
    $password = $_POST['password'];    
    
    $sql = "SELECT * FROM staff WHERE email='$email'";    
    $result = $conn->query($sql);    
    
    if($result->num_rows > 0){    
        $row = $result->fetch_assoc();    
        if($password == $row['password']){    
            $_SESSION['user'] = $row;    
            header("Location: dashboard.php");    
            exit();
        } else {    
            $error = "Wrong Password";    
        }    
    } else {    
        $error = "User Not Found";    
    }    
}    
?>  

<!DOCTYPE html>
<html>
<head>
<title>HOSPITAL LOGIN</title>
<style>
body{
    margin:0;
    font-family:Segoe UI;
    height:100vh;
    
    /* Background image ya hospital mpya */
    background:
    linear-gradient(rgba(13,27,42,0.7), rgba(59, 27, 27, 0.7)),
    url("https://images.pexels.com/photos/11709701/pexels-photo-11709701.jpeg?auto=compress&cs=tinysrgb&w=1600");
    background-size:cover;
    background-position:center;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    color:white;
}

/* Header juu */
.header{
    position:absolute;
    top:40px;
    text-align:center;
}

.header h1{
    margin:0;
    font-size:32px;
    letter-spacing:2px;
    color:#90e0ef;
}

.header p{
    margin-top:5px;
    color:#caf0f8;
}

/* Card */
.card{
    background:rgba(255,255,255,0.1);
    padding:40px;
    width:350px;
    border-radius:18px;
    text-align:center;
    backdrop-filter:blur(10px);
    box-shadow:0 0 20px rgba(240, 0, 0, 0.3);
}

.error-message{
    color:red;
    margin-bottom:15px;
    font-weight:bold;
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
}

button:hover{
    background:#1565c0;
}
</style>
</head>
<body>

<div class="header">
    <h1>Hospital Information system</h1>
    <p>We are here for ure health</p>
</div>

<div class="card">
<h2>Login</h2>

<?php if($error != ""): ?>
    <div class="error-message"><?php echo $error; ?></div>
<?php endif; ?>

<form method="POST">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button name="login">Login</button>
</form>
</div>

</body>
</html>