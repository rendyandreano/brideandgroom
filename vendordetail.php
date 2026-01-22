<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor Detail - Alissha Bride</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="vendordetail.css">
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
        <section class="vendor-header">
            <div class="vendor-info">
                <img src="Object/Vendor Logo.png" alt="Joglo Wedding Logo">
                <div class="vendor-details">
                    <h1>Joglo Wedding</h1>
                    <p>Bridal • 4 Lain-lain</p>
                    <p>Yogyakarta - Indonesia</p>
                    <p>$ <span class="rating">★ 4.8/5</span></p>
                    <p>Aktif 2 jam lalu •</p>
                </div>
            </div>
            <div class="vendor-buttons">
                <button class="chat-vendor">Chat Vendor</button>
                <button class="price-list">Order This Vendor</button>
            </div>
        </section>
        <section class="date-reschedule">
            <p>Vendor ini menyediakan fitur date reschedule and order cancelation. Hubungi sekarang untuk informasi lebih lanjut! <a href="#">Selengkapnya</a></p>
        </section>
        <nav class="vendor-nav">
            <a>Vendor Information</a>
            <p><span>Joglo Wedding</span> is a premier wedding planning and event management service based in Jakarta, Indonesia. Specializing in creating unforgettable wedding experiences, Joglo Wedding combines traditional Indonesian aesthetics with modern elegance to ensure your special day is truly unique and memorable. At Joglo Wedding, we understand that every couple has their own vision for their wedding day. Our dedicated team of professionals works closely with you to bring your dream wedding to life, paying meticulous attention to every detail from the initial consultation to the final celebration. We offer a comprehensive range of services, including venue selection, catering, floral arrangements, decor, photography, entertainment, and more. Our hallmark is the incorporation of the traditional Javanese "Joglo" style, which brings a touch of cultural heritage and timeless beauty to your wedding. Whether you desire a grand celebration or an intimate gathering, our beautifully crafted Joglo structures and decorations provide a stunning backdrop for your vows and festivities. With a reputation for excellence and personalized service, Joglo Wedding has been recognized as one of the top wedding vendors in Jakarta. We take pride in our client-centric approach, ensuring that your wedding is a reflection of your love story, tastes, and personalities.
            </p>
            <a href="#">Store (99)</a>
            <p>Contact Information:
                Phone: +62 xxx xxx
                Email: contact@joglowedding.com
                Website: www.joglowedding.com
                Social Media: Follow us on Instagram, Facebook, and Twitter @JogloWedding
                Location: Malang, Indonesia
            </p>
            <a href="#">Album (675)</a>
            <div>
                <img src="Object/Vendor 1.png" alt="">
            </div>
            <a href="#">Harga</a>
            <p>All in package with 25% off $500
                3 package items $400
            </p>
            <a href="#">Tentang Kami</a>
            <p>Let Joglo Wedding be your partner in creating a beautiful, meaningful, and unforgettable celebration of love.
            </p>
            <p>Find us at:
                Soekarno-hatta street, number 24A Malang, East Java, Indonesia.
                <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d23565.885179436747!2d112.63856921194804!3d-7.952039515319129!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sid!2sid!4v1717080870751!5m2!1sid!2sid" width="400" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </p>
            <a href="#">Package</a>
            <p>Wedding Dress, Wedding Venue, Catering, Decoration, Wedding Makeup, Photography</p>
        </nav>
        <section class="products">
            <h2>Semua Produk</h2>
            <a href="#">Lihat Semua (99)</a>
            <div class="product-gallery">
                <div class="product-item">
                    <img src="Object/Product1.jpg" alt="Product 1">
                    <span class="flexi-reschedule-label">Flexi Reschedule</span>
                </div>
                <div class="product-item">
                    <img src="Object/Product2.jpg" alt="Product 2">
                    <span class="flexi-reschedule-label">Flexi Reschedule</span>
                </div>
                <div class="product-item">
                    <img src="Object/Product3.jpg" alt="Product 3">
                    <span class="flexi-reschedule-label">Flexi Reschedule</span>
                </div>
                <div class="product-item">
                    <img src="Object/Product4.jpg" alt="Product 4">
                    <span class="flexi-reschedule-label">Flexi Reschedule</span>
                </div>
            </div>
        </section>
    </main>
    <footer>
        <div class="footer-links">
            <a href="homepage.php" data-i18n="footer_bride_groom">BRIDE & GROOM</a>
            <a href="about.php" data-i18n="footer_about">About Bride & Groom</a>
            <a href="about.php" data-i18n="footer_contact">Contact Us</a>
            <a href="about.php" data-i18n="footer_help">Helpdesk</a>
            <a href="#" data-i18n="footer_privacy">Privacy & Policy</a>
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
    <script src="vendordetail.js"></script>
</body>
</html>