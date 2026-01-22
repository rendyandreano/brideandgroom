<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome! Bride and Groom</title>
    <link rel="stylesheet" href="chat.css">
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
    <main>
        <div class="container">
        <h1>Chat</h1>
        <div class="controls">
            <div class="checkbox"><input type="checkbox"> Select</div>
            <div class="sort-buttons">
                <button>Unread</button>
                <button>Unreply</button>
                <select id="sortby" class="sortby-dropdown">
                    <option value="shortby">Shortby</option>
                    <option value="latest">Latest</option>
                    <option value="longest">Longest</option>
                </select>
            </div>
            <div class="search-container">
                <input type="text" placeholder="Search">
                <button class="search-button">Search</button>
            </div>
            <div><button class="delete-chat"><img src="Object/Trash.png" alt="Delete Chat"></button>
            </div>
        </div>
        <div class="chat-list">
            <div class="chat-item">
                <img src="Object/Vendor.png" alt="Nomad Weddings">
                <div class="chat-info">
                    <p>Nomad Weddings</p>
                    <h3>Last message will be shown here</h3>
                </div>
            </div>
            <div class="chat-item">
                <img src="Object/Vendor.png" alt="Luxury">
                <div class="chat-info">
                    <p>Luxury</p>
                    <h3>Last message will be shown here</h3>
                </div>
            </div>
            <div class="chat-item">
                <img src="Object/Vendor.png" alt="Kisah Kita">
                <div class="chat-info">
                    <p>Kisah Kita</p>
                    <h3>Last message will be shown here</h3>
                </div>
            </div>
            <div class="chat-item">
                <img src="Object/Vendor.png" alt="Bailly Dupont">
                <div class="chat-info">
                    <p>Bailly Dupont</p>
                    <h3>Last message will be shown here</h3>
                </div>
            </div>
            <div class="chat-item">
                <img src="Object/Vendor.png" alt="Kingdom Weddings">
                <div class="chat-info">
                    <p>Kingdom Weddings</p>
                    <h3>Last message will be shown here</h3>
                </div>
            </div>
        </div>
    </div>
    </main>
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