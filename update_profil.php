<?php
session_start();
require 'function.php'; // Include your database connection and other functions

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id'];

if (isset($_POST['save'])) {
    $full_name = mysqli_real_escape_string($conn, $_POST['full-name']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone_number = mysqli_real_escape_string($conn, $_POST['phone-number']);
    $bride_name = mysqli_real_escape_string($conn, $_POST['bride-name']);
    $groom_name = mysqli_real_escape_string($conn, $_POST['groom-name']);
    $wedding_date = mysqli_real_escape_string($conn, $_POST['wedding-date']);
    $budget = mysqli_real_escape_string($conn, $_POST['budget']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);

    $sql = "UPDATE users SET 
            full_name='$full_name', 
            username='$username', 
            email='$email', 
            phone_number='$phone_number', 
            bride_name='$bride_name', 
            groom_name='$groom_name', 
            wedding_date='$wedding_date', 
            budget='$budget', 
            location='$location' 
            WHERE id='$id_user'";

    if (mysqli_query($conn, $sql)) {
        header("Location: profil.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>
