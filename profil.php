<?php
session_start();
require 'config.php'; // Ensure this file includes your database connection

// Check if the user is logged in
if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit;
}

// Fetch user data from the database
$user_id = $_SESSION['id'];
$sql = "SELECT * FROM login WHERE id='$user_id'";
$query = mysqli_query($conn, $sql);

if ($query && mysqli_num_rows($query) > 0) {
    $user = mysqli_fetch_assoc($query);
} else {
    echo "User data not found.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="stylesheet" href="profil.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <div class="logo">
            <img src="Object/Logo.png" alt="Logo">
        </div>
        <nav>
            <a href="homepage.php" data-i18n="home">Home</a>
            <a href="vendor.php" data-i18n="vendor">Vendor</a>
            <a href="chat.php" data-i18n="chat">Chat</a>
            <a href="budgetcalculator.php" data-i18n="budget_calculator">Budget Calculator</a>
            <a href="about.php" data-i18n="about">About</a>
        </nav>
        <div class="dropdown">
            <button class="dropdown-button">
                <img src="Object/Profil.png" alt="Profile Logo" class="profile-logo">
            </button>
            <div class="dropdown-content">
                <a href="profil.php">Profile</a>
                <a href="about.php">Support</a>
                <a href="about.php">Privacy</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </header>
    <div class="profile-container">
        <div class="profile-header">
            <img src="<?php echo htmlspecialchars($user['profile_picture'] ?? 'Object/Orang Jelek.jpg'); ?>" alt="Profile Picture">
            <div class="profile-info">
                <h2><?php echo htmlspecialchars($user['nama_lengkap']); ?></h2>
                <h3><?php echo htmlspecialchars($user['username']); ?></h3>
                <p>Email: <?php echo htmlspecialchars($user['email']); ?></p>
                <p>Nomor Telepon: <?php echo htmlspecialchars($user['phone_number']); ?></p>
            </div>
        </div>

        <div class="profile-details">
            <h4>Wedding Details</h4>
            <div class="detail-item">
                <span>Bride's Name:</span>
                <span><?php echo htmlspecialchars($user['bride_name']); ?></span>
            </div>
            <div class="detail-item">
                <span>Groom's Name:</span>
                <span><?php echo htmlspecialchars($user['groom_name']); ?></span>
            </div>
            <div class="detail-item">
                <span>Tanggal Pernikahan:</span>
                <span><?php echo htmlspecialchars($user['wedding_date']); ?></span>
            </div>
            <div class="detail-item">
                <span>Budget:</span>
                <span><?php echo htmlspecialchars($user['budget']); ?></span>
            </div>
            <div class="detail-item">
                <span>Lokasi Pernikahan:</span>
                <span><?php echo htmlspecialchars($user['location']); ?></span>
            </div>
        </div>
        <button class="edit-button"><a href="editprofil.php">Edit Profile</a></button>
    </div>
    <footer>
        <div class="footer-links">
            <a href="homepage.php" data-i18n="footer_bride_groom">BRIDE & GROOM</a>
            <a href="about.php" data-i18n="footer_about">About Bride & Groom</a>
            <a href="about.php" data-i18n="footer_contact">Contact Us</a>
            <a href="about.php" data-i18n="footer_help">Helpdesk</a>
            <a href="about.php" data-i18n="footer_privacy">Privacy & Policy</a>
            <label for="language-select" data-i18n="footer_language"></label>
            <select id="language-select" onchange="changeLanguage()">
                <option value="en">English</option>
                <option value="id">Bahasa Indonesia</option>
                <option value="zh">中文 (Chinese)</option>
                <option value="ja">日本語 (Japanese)</option>
                <option value="ar">العربية (Arabic)</option>
            </select>
            <img src="Object/IG Icon.png" alt="Instagram">
            <img src="Object/Youtube Icon.png" alt="YouTube">
        </div>
    </footer>
</body>
</html>
