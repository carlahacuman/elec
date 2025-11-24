<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "election";

$conn = new mysqli ($servername , $username , $password , $database);
    if ($conn->connect_error){
        die("Connection Failed!" .$conn->connect_error);
    }

$posName = $_POST['posName'];
$numOfPositions = $_POST['numOfPositions'];

$sql = "INSERT INTO (positon posName, numOfPositions) VALUES (posName = '$posName', numOfPositions = '$numOfPositions')";
if ($conn->query($sql) ===TRUE){
    echo"Successfully Added";
} else {
    echo"ERROR!" .$conn_error;
}

$conn->close();
?>