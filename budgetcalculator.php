<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title data-i18n="title">Welcome! Bride and Groom</title>
    <link rel="stylesheet" href="budgetcalculator.css">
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
        <section class="budget-calculator">
            <h1>Budget Calculator</h1>
            <p>Let’s make your wedding become unforgettable memories with planning your budget effectively</p>
            <form id="budget-form">
                <div class="form-group">
                    <label for="venue">Venue</label>
                    <input type="number" id="venue" placeholder="Enter amount">
                </div>
                <div class="form-group">
                    <label for="catering">Catering</label>
                    <input type="number" id="catering" placeholder="Enter amount">
                </div>
                <div class="form-group">
                    <label for="decoration">Decoration</label>
                    <input type="number" id="decoration" placeholder="Enter amount">
                </div>
                <div class="form-group">
                    <label for="photography">Photography</label>
                    <input type="number" id="photography" placeholder="Enter amount">
                </div>
                <div class="form-group">
                    <label for="others">Others</label>
                    <input type="number" id="others" placeholder="Enter amount">
                </div>
                <div class="form-group">
                    <label for="currency">Currency</label>
                    <select id="currency">
                        <option value="USD">US Dollar</option>
                        <option value="EUR">Euro</option>
                        <option value="IDR">Indonesian Rupiah</option>
                        <option value="SGD">Singaporean Dollar</option>
                        <option value="JPY">Japan Yen</option>
                        <option value="KRW">Korean Won</option>
                        <option value="AUD">Australian Dollar</option>
                        <!-- Add more currencies as needed -->
                    </select>
                </div>
                <button type="button" onclick="calculateBudget()">Calculate</button>
            </form>
            <div class="result">
                <h2>Total Budget: <span id="total">0</span> <span id="currency-symbol">USD</span></h2>
            </div>
        </section>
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
    <script src="budgetcalculator.js"></script>
</body>
</html>