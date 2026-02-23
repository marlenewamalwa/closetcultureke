<?php

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4223257272637019"
     crossorigin="anonymous"></script>
    <meta name="p:domain_verify" content="ca7c6eeb7be6989a6315a2c99704c008"/>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://fonts.googleapis.com/css?family=Agbalumo' rel='stylesheet'>
    <link rel="icon" type="image/png" href="images/fav.png">
    <style>
        * { box-sizing: border-box; }

        /* General Header Layout */
        .header-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 20px;
            background: #fce4e4;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        /* Logo */
        .logo a {
            font-family: 'Agbalumo';
            font-size: 30px;
            color: #800707;
            text-decoration: none;
            font-weight: bold;
        }

        /* Desktop Navigation */
        .nav {
            flex-grow: 1;
            text-align: center;
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 20px;
            padding: 0;
            margin: 0;
            justify-content: center;
        }

        .nav-links a {
            text-decoration: none;
            font-size: 1rem;
            color: #333;
            transition: color 0.3s;
        }

        .nav-links a:hover { color: #b30000; }

        /* User Area */
        .user-area {
            position: relative;
            display: flex;
            align-items: center;
        }

        .profile-link {
            display: flex;
            align-items: center;
            cursor: pointer;
        }

        .profile-link img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
        }

        .user-name {
            margin-left: 8px;
            font-size: 0.9rem;
            color: #333;
        }

        .user-dropdown {
            position: absolute;
            top: 50px;
            right: 0;
            background: #fff;
            border-radius: 6px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
            min-width: 150px;
            display: none;
            flex-direction: column;
            overflow: hidden;
            z-index: 1000;
        }

        .user-dropdown a {
            padding: 10px 15px;
            text-decoration: none;
            color: #333;
            font-size: 0.9rem;
        }

        .user-dropdown a:hover { background: #fce4e4; }

        .user-area.active .user-dropdown { display: flex; }

        /* Mobile Menu Toggle */
        .menu-toggle {
            display: none;
            flex-direction: column;
            justify-content: space-between;
            width: 30px;
            height: 22px;
            background: none;
            border: none;
            cursor: pointer;
            padding: 0;
            z-index: 1001;
        }

        .menu-toggle span {
            display: block;
            width: 100%;
            height: 3px;
            background-color: #333;
            border-radius: 3px;
            transition: transform 0.3s ease, opacity 0.3s ease;
        }

        /* Hamburger → X animation */
        .menu-toggle.open span:nth-child(1) { transform: translateY(9px) rotate(45deg); }
        .menu-toggle.open span:nth-child(2) { opacity: 0; }
        .menu-toggle.open span:nth-child(3) { transform: translateY(-9px) rotate(-45deg); }

        /* ─── Mobile Styles ─── */
        @media (max-width: 768px) {

            .header-container {
                flex-wrap: wrap;
                gap: 10px;
            }

            /* Row 1: logo | hamburger + user icon */
            .logo { flex: 1; }

            .right-controls {
                display: flex;
                align-items: center;
                gap: 15px;
            }

            .menu-toggle { display: flex; }

            /* Hide desktop nav by default on mobile */
            .nav {
                order: 3;              /* push below row 1 */
                width: 100%;
                display: none;
                flex-direction: column;
                background: #fce4e4;
                padding: 10px 0;
                border-top: 1px solid #f0c0c0;
            }

            .nav.active { display: flex; }

            .nav-links {
                flex-direction: column;
                align-items: flex-start;
                gap: 0;
                width: 100%;
            }

            .nav-links li { width: 100%; }

            .nav-links li a {
                display: block;
                padding: 12px 20px;
                width: 100%;
                font-size: 1rem;
                border-bottom: 1px solid #f0c0c0;
            }

            .nav-links li:last-child a { border-bottom: none; }

            /* User dropdown on mobile */
            .user-name { display: none; }

            .user-dropdown {
                top: 45px;
                right: 0;
            }
        }
    </style>
</head>
<body>
<header>
    <div class="header-container">
        <!-- Logo (Left) -->
        <h1 class="logo"><a href="index.php">Closet Culture</a></h1>

        <!-- On mobile: hamburger + user icon sit together on the right -->
        <div class="right-controls">
            <button class="menu-toggle" aria-label="Toggle menu">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <!-- User Icon -->
            <div class="user-area">
                <div class="profile-link" id="userToggle">
                    <img src="uploads/profiles/user.png" alt="User">
                    <?php if (isset($_SESSION['username'])): ?>
                        <span class="user-name">Hi, <?= htmlspecialchars($_SESSION['username']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="user-dropdown">
                    <?php if (isset($_SESSION['username'])): ?>
                        <a href="profile.php">My Profile</a>
                        <a href="logout.php">Logout</a>
                    <?php else: ?>
                        <a href="login.php">Login</a>
                        <a href="register.php">Sign Up</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Navigation (full width below on mobile) -->
        <nav class="nav">
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="brands.php">Brands</a></li>
                <li><a href="blog.php">Stories</a></li>
            </ul>
        </nav>
    </div>
</header>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const menuToggle = document.querySelector(".menu-toggle");
    const nav = document.querySelector(".nav");
    const userArea = document.querySelector(".user-area");
    const userToggle = document.getElementById("userToggle");

    // Mobile menu toggle
    menuToggle.addEventListener("click", function (e) {
        e.stopPropagation();
        nav.classList.toggle("active");
        menuToggle.classList.toggle("open");
        // Close user dropdown if open
        userArea.classList.remove("active");
    });

    // User dropdown toggle
    userToggle.addEventListener("click", function (e) {
        e.stopPropagation();
        userArea.classList.toggle("active");
        // Close nav menu if open
        nav.classList.remove("active");
        menuToggle.classList.remove("open");
    });

    // Close everything when clicking outside
    document.addEventListener("click", function (e) {
        if (!nav.contains(e.target) && !menuToggle.contains(e.target)) {
            nav.classList.remove("active");
            menuToggle.classList.remove("open");
        }
        if (!userArea.contains(e.target)) {
            userArea.classList.remove("active");
        }
    });
});
</script>
</body>
</html>