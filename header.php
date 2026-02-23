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
    <link rel="icon" type="image/png" href="images/favv.png">
    <style>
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

        /* Closet Culture Logo */
        .logo a {
            font-size: 1.5rem;
            font-weight: bold;
            font-family: 'Agbalumo';
            font-size: 30px;
            color: #800707;
            text-decoration: none;
        }

        /* User Icon (Right) */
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
            cursor: pointer;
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

        .user-dropdown a:hover {
            background: #fce4e4;
        }

        .user-area.active .user-dropdown {
            display: flex;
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

        .nav-links li {
            display: inline;
        }

        .nav-links a {
            text-decoration: none;
            font-size: 1rem;
            color: #333;
            transition: color 0.3s;
        }

        .nav-links a:hover {
            color: #b30000;
        }

        /* Mobile Menu Toggle */
        .menu-toggle {
            display: none;
            flex-direction: column;
            justify-content: space-between;
            width: 30px;
            height: 25px;
            background: none;
            border: none;
            cursor: pointer;
            padding: 0;
            position: absolute;
            right: 60px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 1001;
        }

        .menu-toggle span {
            display: block;
            width: 100%;
            height: 3px;
            background-color: #333;
            transition: transform 0.3s ease, opacity 0.3s ease;
        }

        /* Mobile Responsive Styles */
        @media (max-width: 768px) {
            .menu-toggle {
                display: flex;
                right: 65px; 
            }
           .user-area {
        flex-shrink: 0;
        min-width: 44px;   /* ensures touch target is preserved */
    }
              .header-container {
        padding: 15px 15px;
    }

            .nav {
                position: absolute;
                top: 100%;
                left: 0;
                width: 250px;
                background-color: #FCE4E4;
                box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);
                padding: 1rem;
                display: none;
                flex-direction: column;
                gap: 10px;
                z-index: 999;
            }

            .nav-links {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .nav-links li {
                width: 100%;
            }

            .nav-links li a {
                display: block;
                padding: 10px;
                width: 100%;
                text-align: left;
            }

            .nav.active {
                display: flex;
            }

            /* Animate Menu Toggle (Hamburger to "X") */
            .menu-toggle.open span:nth-child(1) {
                transform: translateY(8px) rotate(45deg);
            }

            .menu-toggle.open span:nth-child(2) {
                opacity: 0;
            }

            .menu-toggle.open span:nth-child(3) {
                transform: translateY(-8px) rotate(-45deg);
            }

            .user-name {
                display: none;
            }

            .user-dropdown {
                top: 45px;
            }
   
        }
    </style>
</head>
<body>
<header>
    <div class="header-container">
        <!-- Closet Culture Logo (Left) -->
        <h1 class="logo"><a href="index.php">Closet Culture</a></h1>

        <!-- Mobile Menu Toggle (Hamburger) -->
        <button class="menu-toggle" aria-label="Toggle menu">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <!-- Navigation (Center) -->
        <nav class="nav">
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="brands.php">Brands</a></li>
                <li><a href="blog.php">Stories</a></li>
            </ul>
        </nav>

        <!-- User Icon (Right) -->
        <div class="user-area">
            <div class="profile-link" id="userToggle">
                <img src="uploads/profiles/user.png" alt="User">
                <?php if (isset($_SESSION['username'])): ?>
                    <span class="user-name">
                        Hi, <?= htmlspecialchars($_SESSION['username']) ?>
                    </span>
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
</header>

<script>
document.addEventListener("DOMContentLoaded", function () {
    // Mobile menu toggle
    const menuToggle = document.querySelector(".menu-toggle");
    const nav = document.querySelector(".nav");

    menuToggle.addEventListener("click", function (e) {
        e.stopPropagation();
        nav.classList.toggle("active");
        menuToggle.classList.toggle("open");
    });

    // Close mobile menu when clicking outside
    document.addEventListener("click", function (e) {
        if (!nav.contains(e.target) && !menuToggle.contains(e.target)) {
            nav.classList.remove("active");
            menuToggle.classList.remove("open");
        }
    });

    // User dropdown toggle
    const userArea = document.querySelector(".user-area");
    const userToggle = document.getElementById("userToggle");

    userToggle.addEventListener("click", function (e) {
        e.stopPropagation();
        userArea.classList.toggle("active");
    });

    // Close user dropdown when clicking outside
    document.addEventListener("click", function (e) {
        if (!userArea.contains(e.target)) {
            userArea.classList.remove("active");
        }
    });
});
</script>
</body>
</html>