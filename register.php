<?php
session_start();
require 'function.php';

// Koneksi ke database
$conn = mysqli_connect("localhost", "root", "", "bride_and_groom");

if(isset($_POST["register"])){

    $nama_lengkap = $_POST['nama_lengkap'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validasi input
    if(empty($username) || empty($nama_lengkap) || empty($password) || empty($confirm_password) || empty($email)){
        $error = "All fields are required";
    } elseif($password !== $confirm_password){
        $error = "Passwords do not match";
    } else {
        // Escaping special characters for security
        $nama_lengkap = mysqli_real_escape_string($conn, $nama_lengkap);
        $username = mysqli_real_escape_string($conn, $username);
        $password = mysqli_real_escape_string($conn, $password);
        $email = mysqli_real_escape_string($conn, $email);

        // Hash password
        $password_hashed = password_hash($password, PASSWORD_DEFAULT);

        // Check if username already exists
        $check_username = "SELECT * FROM login WHERE username='$username'";
        $result = mysqli_query($conn, $check_username);

        if(mysqli_num_rows($result) > 0){
            $error = "Username already exists";
        } else {
            // Insert user into database
            $sql = "INSERT INTO login (nama_lengkap, email, username, password) VALUES ('$nama_lengkap', '$email', '$username', '$password')";

            if(mysqli_query($conn, $sql)){
                $_SESSION['login'] = true;
                $_SESSION['username'] = $username;
                header('Location: login.php');
                exit;
            } else {
                $error = "Registration failed";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Form</title>
    <link rel="stylesheet" href="register.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>
    <div class="register-container">
        <div class="register-box">
            <h2>Register</h2>
            <form action="" method="post">
            <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" required>
            <input type="email" name="email" placeholder="Alamat Email" required>
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="password" name="confirm_password" placeholder="Konfirmasi Password" required>
            <button type="submit" name="register">Register</button>
            </form>
            <p>Sudah punya akun?</p>
            <a href="login.php">Login</a>
        </div>
    </div>
</body>
</html>