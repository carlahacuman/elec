<?php
$servername="localhost";
$username="root";
$password="";
$database="election";

$conn = new mysqli ($servername,$username,$password,$database);
    if ($conn->connect_error){
        die("Connection Failed!" .$conn->connect_error);
    }

$sql = "SELECT * FROM positon";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<!--
    <nav>
        <a href=""></a>
        <a href=""></a>
        <a href=""></a>
        <a href=""></a>
    </nav>-->

    <h1>List of Position</h1>
    <table border = "1" cellpadding ="10" cellspacing ="0" style="width=100% text-align:center">
        <tr>
            <th>Position ID</th>
            <th>Position Name</th>
            <th>Number of Position</th>
            <th>Position Status</th>
            <th>Action</th>
        </tr>

        <?php
            if ($result->num_rows > 0) {
                while ($rows=$result->fetch_assoc()){
                    echo"<tr>";
                    echo"<td>" .htmlspecialchars($rows['posID'])."</td>";
                    echo"<td>" .htmlspecialchars($rows['posName'])."</td>";
                    echo"<td>" .htmlspecialchars($rows['numOfPositions'])."</td>";
                    echo"<td>" .htmlspecialchars($rows['posStat'])."</td>";
                    echo"<td>
                        <a href='editposition.html'><button>Edit</button></a>
                        <a href='delposition.html'><button>Deactivate</button></a>
                        </td>";
                    echo "<tr>";  
                } 
                } else {
                    echo "<tr><td colspan='5'>NO FOUND POSITION</td></tr>";
                }
        ?>
</table>

</body>
</html>

<?php
$conn->close();
?>