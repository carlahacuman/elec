<?php
$servername="localhost";
$username="root";
$password="";
$database="election";

$conn = new mysqli ($servername, $username,$password,$database);
    if($conn->connect_error){
        die("Connection Failed!" .$conn->connect_error);
    }

$posID = $_POST['posID'];

$sql = "UPDATE positon set posStat='close' WHERE posID='$posID'";
    if($conn->query($sql)===TRUE) {
        echo"Deactivated Successfully";
    } else {
        echo"ERROR" .$conn_error;
    }
$conn->close();
?>