<?php
$conn = new mysqli("localhost","root","","his_system");

if($conn->connect_error){
    die("Connection failed");
}

session_start();
?>