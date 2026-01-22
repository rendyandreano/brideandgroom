<?php
$servername = "localhost";
$username = "root";  // sesuaikan dengan username database Anda
$password = "";  // sesuaikan dengan password database Anda
$dbname = "bride_and_groom";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
