<?php
// Koneksi ke database
$conn = mysqli_connect("localhost","root","","bride_and_groom");
if (!$conn){
    die("Error koneksi: " . mysqli_connect_errno());
}
?>