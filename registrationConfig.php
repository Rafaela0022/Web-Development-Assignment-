<?php

//Connection to Database unidatabase

$servername = "localhost";
$username   = "root";
$password   = "";   
$dbname     = "unidatabase";

$conn = new mysqli($servername, $username, $password, $dbname);

if($conn -> connect_error){
    die("Database's connection failed" . $conn -> connect_error);
}
?>



