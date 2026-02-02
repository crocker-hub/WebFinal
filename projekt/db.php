<?php
$servername = "localhost";
$username = "root"; 
$password = "";     
$dbname = "mojabaza";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Greška u spajanju: " . $conn->connect_error);
}
?>