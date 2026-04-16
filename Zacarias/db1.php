<?php
$host = "localhost";
$user = "root";
$pass = "";
$database = "simple_login";

$conn = new mysqli($host, $user, $pass, $database);

if ($conn->connect_error) {
    die("Connection failed: " .mysqli_connect_error());
}
?>