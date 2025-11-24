<?php
$servername="localhost";
$username="root";
$password="";
$database="election";

$conn= new mysqli ($servername,$username,$password,$database);
    if ($conn->connect_error){
        die("Connection Failed!" .$conn->connect_error);
    }

$posID=$_POST ['posID'];
$posName=$_POST['posName'];
$numOfPositions =$_POST['numOfPositions'];

$sql = "UPDATE positon set posName='$posName', numOfPositions='$numOfPositions' WHERE posID='$posID'";
    if($conn->query($sql) === TRUE){
        echo"UPDATED";
    } else {
        echo "ERROR!" .$conn_error;
    }
$conn->close();
?>