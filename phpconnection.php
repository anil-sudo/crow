<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "crud";

$conn = new mysqli($servername, $username, $password,$dbname);

if($conn->connect_error){
    die ("Couldn't connect to database".$conn->connect_error);
}

?>