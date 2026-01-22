<?php
session_start();

require 'config.php'; // Make sure you have your database connection file

if (isset($_POST["login"])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $username = mysqli_real_escape_string($conn, $username);
    $password = mysqli_real_escape_string($conn, $password);

    $sql = "SELECT * FROM login WHERE username='$username' AND password='$password'";
    $query = mysqli_query($conn, $sql);

    if ($query) {
        if (mysqli_num_rows($query) > 0) {
            $user = mysqli_fetch_assoc($query);
            $_SESSION['id'] = $user['id']; // Correctly store user ID in the session

            // Set session variables
            $_SESSION['login'] = true;

            // Redirect to edit profile page
            header('Location: homepage.php');
            exit;
        } else {
            $error = "Username or password is incorrect.";
        }
    } else {
        $error = "Query failed: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <link rel="stylesheet" href="login.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <h2>Login</h2>
            <?php if (isset($error)): ?>
                <p style="color: red;"><?php echo $error; ?></p>
            <?php endif; ?>
            <form action="login.php" method="post">
                <input type="text" name="username" id="username" placeholder="Username" required>
                <input type="password" name="password" id="password" placeholder="Password" required>
                <button type="submit" name="login">Login</button>
            </form>
            <p>OR</p>
            <a href="register.php">Register?</a>
        </div>
    </div>
</body>
</html>
