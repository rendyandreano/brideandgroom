<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title data-i18n="title">Welcome! Bride and Groom</title>
    <link rel="stylesheet" href="vendor.css">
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
        <section class="vendor-hero">
            <div class="hero-text">
                <h1 id="hero-title" data-i18n="vendor_title">Choose the Best Vendor <span>for Your Wedding</span></h1>
                <p id="hero-description" data-i18n="vendor_description">
                    <span>There is one proverb said that</span>
                    <span>“In the arithmetic of love, one plus one equals everything, and two minus one equals nothing.”</span>
                    <span>—Mignon McLaughlin</span>
                    <span>So choose the right vendor for your wedding, for your very special day.</span>
                </p>                            
            </div>
        </section>
        <div class="controls">
            <div class="sort-buttons">
                <select id="category" class="sortby-dropdown">
                    <option value="a">All Category</option>
                    <option value="b">B</option>
                </select>
                <select id="category" class="sortby-dropdown">
                    <option value="a">All Countries</option>
                    <option value="b">B</option>
                </select>
                <select id="category" class="sortby-dropdown">
                    <option value="a">All Cities</option>
                    <option value="b">B</option>
                </select>
                <select id="category" class="sortby-dropdown">
                    <option value="a">All Price</option>
                    <option value="b">B</option>
                </select>
            </div>
            <div class="search-container">
                <input type="text" placeholder="Search">
                <button class="search-button">Search</button>
            </div>
        </div>
        <section class="vendor-list">
            <div class="vendor-grid">
                <!-- Repeating Vendor Items -->
                <div class="vendor-item">
                    <img src="Object/Vendor 1.png" alt="Sample Vendor">
                    <h3>Kimono Wedding</h3>
                    <p>Basic Japanese Style</p>
                    <h4>Tokyo, Japan</h4>
                    <p><span>$200-$500</span></p>
                    <h5>4.8/5 (837 Reviews)</h5>
                    <button><a href="vendordetail.php">Select</a></button>
                </div>
                <div class="vendor-item">
                    <img src="Object/Vendor 2.png" alt="Sample Vendor">
                    <h3>Joglo Wedding</h3>
                    <p>Javanese Concept</p>
                    <h4>Yogyakarta, Indonesia</h4>
                    <p><span>$200-$500</span></p>
                    <h5>4.8/5 (837 Reviews)</h5>
                    <button><a href="vendordetail.php">Select</a></button>
                </div>
                <div class="vendor-item">
                    <img src="Object/Vendor 3.png" alt="Sample Vendor">
                    <h3>Elegance Wedding</h3>
                    <p>Modern Style</p>
                    <h4>Edinburgh, Scotland</h4>
                    <p><span>$200-$500</span></p>
                    <h5>4.8/5 (837 Reviews)</h5>
                    <button><a href="vendordetail.php">Select</a></button>
                </div>
                <div class="vendor-item">
                    <img src="Object/Vendor 4.png" alt="Sample Vendor">
                    <h3>Cherished Occasion</h3>
                    <p>Old European</p>
                    <h4>Bern, Switzerland</h4>
                    <p><span>$200-$500</span></p>
                    <h5>4.8/5 (837 Reviews)</h5>
                    <button><a href="vendordetail.php">Select</a></button>
                </div>
                <div class="vendor-item">
                    <img src="Object/Vendor 5.jpg" alt="Sample Vendor">
                    <h3>Bluewed</h3>
                    <p>Modern Style</p>
                    <h4>Jakarta, Indonesia</h4>
                    <p><span>$200-$500</span></p>
                    <h5>4.8/5 (837 Reviews)</h5>
                    <button><a href="vendordetail.php">Select</a></button>
                </div>
                <div class="vendor-item">
                    <img src="Object/Vendor 6.jpg" alt="Sample Vendor">
                    <h3>Evensimple</h3>
                    <p>Minimalist Concept</p>
                    <h4>Berlin, Geremany</h4>
                    <p><span>$200-$500</span></p>
                    <h5>4.8/5 (837 Reviews)</h5>
                    <button><a href="vendordetail.php">Select</a></button>
                </div>
                <div class="vendor-item">
                    <img src="Object/Vendor 7.jpg" alt="Sample Vendor">
                    <h3>Evensimple</h3>
                    <p>Minimalist Concept</p>
                    <h4>Moskow, Russian</h4>
                    <p><span>$200-$500</span></p>
                    <h5>4.8/5 (837 Reviews)</h5>
                    <button><a href="vendordetail.php">Select</a></button>
                </div>
                <div class="vendor-item">
                    <img src="Object/Vendor 17.jpg" alt="Sample Vendor">
                    <h3>Evensimple</h3>
                    <p>Minimalist Concept</p>
                    <h4>Denpasar, Indonesia</h4>
                    <p><span>$200-$500</span></p>
                    <h5>4.8/5 (837 Reviews)</h5>
                    <button><a href="vendordetail.php">Select</a></button>
                </div>
                <!-- Add more vendor items as needed -->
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
            <label for="language-select" data-i18n="footer_language">Language</label>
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
    <script src="vendor.js"></script>
</body>
</html>