<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Bride and Groom</title>
    <link rel="stylesheet" href="about.css">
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
        <section class="about-section">
            <h1>About Bride and Groom</h1>
            <p>Welcome to Bride and Groom, your ultimate destination for creating unforgettable wedding memories. Our platform connects you with the best vendors to make your special day perfect. From planning to execution, we're here to support you every step of the way.</p>
            <h2>"Bride and Groom is a comprehensive and inspiring global wedding directory and marketplace that helps connect wedding professionals and vendors with engaged couples worldwide."</h2>
            <h3>Save Time</h3>
            <span><img src="Object/Clock.png" alt=""></span>
            <h4>Effective and efficient, now users can search and order wedding vendors just at their finger from anywhere, anytime. Faster and easily.</h4>
            <h3>Effortless</h3>
            <span><img src="Object/energy.png" alt=""></span>
            <h4>No more wasting energy to prepare the wedding especially to finding the wedding’s vendor.</h4>
            <h3>Affordable</h3>
            <span><img src="Object/save money.png" alt=""></span>
            <h4>There was much more cheapper comparing with the offline based vendor also saving more with discount available on the web.</h4>
            <h5>Find us at:</h5>
            <h6>Soekarno-hatta street 24A, Malang, East Java, Indonesia.<iframe src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d23565.885179436747!2d112.63856921194804!3d-7.952039515319129!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sid!2sid!4v1717080870751!5m2!1sid!2sid" width="400" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </h6>
        </section>
        <section class="team-section">
            <div class="team-member">
                <img src="Object/Logo.png" alt="Founder">
                <h3>Rendy Andreano Prayoga</h3>
                <p>Founder</p>
                <h4>Instagram: @brideandgroomweb Website: www.brideandgroom.com Telp: +628123456789</h4>
                    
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
</body>
</html>