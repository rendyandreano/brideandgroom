

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title data-i18n="title">Welcome! Bride and Groom</title>
    <link rel="stylesheet" href="homepage.css">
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
        <section class="hero">
            <div class="hero-text">
                <h1 id="hero-title" data-i18n="hero_title">Welcome to,</h1>
                <h2 id="hero-subtitle" data-i18n="hero_subtitle">Bride <span>and Groom</span></h2>
                <p id="hero-description" data-i18n="hero_description">Let’s Make Your Wedding Become Unforgettable Memories</p>
                <button><a href="vendor.php" data-i18n="explore">Explore</a></button>
            </div>
        </section>
        <section class="vendors">
            <h2 id="vendor-title" data-i18n="vendor_title">Choose the Best Vendor <span>for Your Wedding</span></h2>
            <p class="vendors-description" id="vendor-description" data-i18n="vendor_description">There is more than 10.000+ vendors are available for you, choose the best vendor based on what you want. find out more</p>
            <button class="see-more"><a href="vendor.php" data-i18n="see_more">See More</a></button>
            <div class="vendor-grid">
                <!-- Repeating Vendor Items -->
                <div class="vendor-item">
                    <img src="Object/Vendor 1.png" alt="Sample Vendor">
                    <h3><button>Kimono Wedding</button></h3>
                    <p>Basic Japanese Style</p>
                    <p><span>Start $200</span></p>
                </div>
                <div class="vendor-item">
                    <img src="Object/Vendor 2.png" alt="Sample Vendor">
                    <h3><button>Joglo Wedding</button></h3>
                    <p>Javanese Concept</p>
                    <p><span>Start $200</span></p>
                </div>
                <div class="vendor-item">
                    <img src="Object/Vendor 3.png" alt="Sample Vendor">
                    <h3><button>Elegance Wedding</button></h3>
                    <p>Modern Style</p>
                    <p><span>Start $200</span></p>
                </div>
                <div class="vendor-item">
                    <img src="Object/Vendor 4.png" alt="Sample Vendor">
                    <h3><button>Cherished Occasion</button></h3>
                    <p>Old European</p>
                    <p><span>Start $200</span></p>
                </div>
                <div class="vendor-item">
                    <img src="Object/Vendor 5.jpg" alt="Sample Vendor">
                    <h3><button>Bluewed</button></h3>
                    <p>Modern Style</p>
                    <p><span>Start $200</span></p>
                </div>
                <div class="vendor-item">
                    <img src="Object/Vendor 6.jpg" alt="Sample Vendor">
                    <h3><button>Evensimple</button></h3>
                    <p>Minimalist Concept</p>
                    <p><span>Start $200</span></p>
                </div>
                <div class="vendor-item">
                    <img src="Object/Vendor 7.jpg" alt="Sample Vendor">
                    <h3><button>リコン(Rakkukon)</button></h3>
                    <p>Basic Japanese Style</p>
                    <p><span>Start $200</span></p>
                </div>
                <div class="vendor-item">
                    <img src="Object/Vendor 8.jpg" alt="Sample Vendor">
                    <h3><button>対象(Campaign)</button></h3>
                    <p>Basic Japanese Style</p>
                    <p><span>Start $200</span></p>
                </div>
                <div class="vendor-item">
                    <img src="Object/Vendor 9.jpg" alt="Sample Vendor">
                    <h3><button>Ethereal</button></h3>
                    <p>Basic Japanese Style</p>
                    <p><span>Start $200</span></p>
                </div>
                <div class="vendor-item">
                    <img src="Object/Vendor 10.jpg" alt="Sample Vendor">
                    <h3><button>Serene Symphony</button></h3>
                    <p>Basic Japanese Style</p>
                    <p><span>Start $200</span></p>
                </div>
                <div class="vendor-item">
                    <img src="Object/Vendor 11.jpeg" alt="Sample Vendor">
                    <h3><button>Amour Aria</button></h3>
                    <p>Basic Japanese Style</p>
                    <p><span>Start $200</span></p>
                </div>
                <div class="vendor-item">
                    <img src="Object/Vendor 12.jpg" alt="Sample Vendor">
                    <h3><button>Svelte Soirée</button></h3>
                    <p>Basic Japanese Style</p>
                    <p><span>Start $200</span></p>
                </div>
                <div class="vendor-item">
                    <img src="Object/Vendor 13.jpg" alt="Sample Vendor">
                    <h3><button>Dream day</button></h3>
                    <p>Basic Japanese Style</p>
                    <p><span>Start $200</span></p>
                </div>
                <div class="vendor-item">
                    <img src="Object/Vendor 14.jpg" alt="Sample Vendor">
                    <h3><button>Celebrations co.</button></h3>
                    <p>Basic Japanese Style</p>
                    <p><span>Start $200</span></p>
                </div>
                <div class="vendor-item">
                    <img src="Object/Vendor 15.jpg" alt="Sample Vendor">
                    <h3><button>Wedding Doctor</button></h3>
                    <p>Basic Japanese Style</p>
                    <p><span>Start $200</span></p>
                </div>
                <div class="vendor-item">
                    <img src="Object/Vendor 16.jpg" alt="Sample Vendor">
                    <h3><button>Ivory Elegance</button></h3>
                    <p>Basic Japanese Style</p>
                    <p><span>Start $200</span></p>
                </div>
            </div>
        </section>
        <button class="explore-more"><a href="vendor.php" data-i18n="explore_more">Explore More</a></button>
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
    <script src="homepage.js"></script>
</body>
</html>