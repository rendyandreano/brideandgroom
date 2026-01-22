<?php
session_start();
require 'config.php';

// Ensure the user is logged in
if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit;
}

$id = $_SESSION['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullName = $_POST['full-name'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $phoneNumber = $_POST['phone-number'];
    $brideName = $_POST['bride-name'];
    $groomName = $_POST['groom-name'];
    $weddingDate = $_POST['wedding-date'];
    $budget = $_POST['budget'];
    $location = $_POST['location'];

    // Handle profile picture upload
    $profilePicture = $_POST['existing-profile-picture']; // Default to existing profile picture
    if (isset($_FILES['profile-picture']) && $_FILES['profile-picture']['error'] == UPLOAD_ERR_OK) {
        $targetDir = "uploads/";
        $targetFile = $targetDir . basename($_FILES['profile-picture']['name']);
        $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

        // Check if the file is an image
        $check = getimagesize($_FILES['profile-picture']['tmp_name']);
        if ($check !== false) {
            if (move_uploaded_file($_FILES['profile-picture']['tmp_name'], $targetFile)) {
                $profilePicture = $targetFile;
            }
        }
    }

    $sql = "UPDATE login SET nama_lengkap=?, username=?, email=?, phone_number=?, bride_name=?, groom_name=?, wedding_date=?, budget=?, location=?, profile_picture=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssssssi", $fullName, $username, $email, $phoneNumber, $brideName, $groomName, $weddingDate, $budget, $location, $profilePicture, $id);
    
    if ($stmt->execute()) {
        header('Location: profil.php');
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }
}

// Fetch user details
$sql = "SELECT * FROM login WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    echo "User not found.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link rel="stylesheet" href="editprofil.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <div class="logo">
            <img src="Object/Logo.png" alt="Logo">
        </div>
        <nav>
            <a href="homepage.php">Home</a>
            <a href="vendor.php">Vendor</a>
            <a href="chat.php">Chat</a>
            <a href="budgetcalculator.php">Budget Calculator</a>
            <a href="about.php">About</a>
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
            <img src="<?php echo htmlspecialchars($user['profile_picture'] ?? 'Object/Orang Jelek.jpg'); ?>" alt="Profile Picture" id="profile-picture">
            <button class="edit-photo" onclick="document.getElementById('profile-pic-input').click()">Edit</button>
        </div>
        <div class="profile-details">
            <form class="edit-profile-form" method="POST" action="editprofil.php" enctype="multipart/form-data">
                <input type="file" id="profile-pic-input" name="profile-picture" style="display: none;" accept="image/*" onchange="loadFile(event)">
                <h3>Edit Profile</h3>
                <label for="full-name">Full Name</label>
                <input type="text" id="full-name" name="full-name" value="<?php echo htmlspecialchars($user['nama_lengkap']); ?>">

                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user['username']); ?>">

                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>">

                <label for="phone-number">Phone Number</label>
                <input type="text" id="phone-number" name="phone-number" value="<?php echo htmlspecialchars($user['phone_number']); ?>">

                <label for="bride-name">Bride's Name</label>
                <input type="text" id="bride-name" name="bride-name" value="<?php echo htmlspecialchars($user['bride_name']); ?>">

                <label for="groom-name">Groom's Name</label>
                <input type="text" id="groom-name" name="groom-name" value="<?php echo htmlspecialchars($user['groom_name']); ?>">

                <label for="wedding-date">Tanggal Pernikahan</label>
                <input type="date" id="wedding-date" name="wedding-date" value="<?php echo $user['wedding_date']; ?>">

                <label for="budget">Budget</label>
                <input type="number" id="budget" name="budget" value="<?php echo $user['budget']; ?>">

                <label for="location">Lokasi Pernikahan</label>
                <input type="text" id="location" name="location" value="<?php echo htmlspecialchars($user['location']); ?>">

                <input type="hidden" name="existing-profile-picture" value="<?php echo htmlspecialchars($user['profile_picture']); ?>">

                <button type="submit" class="save-button">Save Changes</button>
            </form>
        </div>
    </div>
    <footer>
        <div class="footer-links">
            <a href="homepage.php">BRIDE & GROOM</a>
            <a href="about.php">About Bride & Groom</a>
            <a href="about.php">Contact Us</a>
            <a href="about.php">Helpdesk</a>
            <a href="about.php">Privacy & Policy</a>
            <label for="language-select"></label>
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
    <script>
        function loadFile(event) {
            const profilePic = document.getElementById('profile-picture');
            profilePic.src = URL.createObjectURL(event.target.files[0]);
            profilePic.onload = () => {
                URL.revokeObjectURL(profilePic.src); // Free memory
            }
        }
    </script>
</body>
</html>
