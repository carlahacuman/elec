<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "election";

$conn = new mysqli ($servername , $username , $password , $database);
    if ($conn->connect_error){
        die("Connection Failed!" .$conn->connect_error);
    }

$candFName= $_POST['candFName'];
$candMName = $_POST['candMName'];
$candLName = $_POST['candLName'];
$posID = $_POST['posID'];

$sql = "INSERT INTO candidates (candFName, candMName, candLName, posID) VALUES (candFName = '$candFName', candMName = '$candMName', candLName = '$candLName', posID = '$posID')";
if ($conn->query($sql) ===TRUE){
    echo"Successfully Added";
} else {
    echo"ERROR!" .$conn_error;
}

$conn->close();
?>