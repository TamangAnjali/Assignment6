<?php
$servername = "localhost:3306";
$username = "root";
$password = "";
$dbname = "Company";
//create a connection
$conn = new mysqli($servername, $username, $password, $dbname);
 
//check connection
if(!$conn){
    die("Connection failed: ". mysqli_connect_error());
}
echo "Connected successfully";

//step4 close connection
mysqli_close($conn);
?>