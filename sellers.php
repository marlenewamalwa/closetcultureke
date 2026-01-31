<?php
include 'db.php'; // Include your database connection
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4223257272637019"
     crossorigin="anonymous"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link href='https://fonts.googleapis.com/css?family=Agbalumo' rel='stylesheet'>
     <link rel="icon" type="image/png" href="images/favv.png">
    <title>Sellers</title>
    <style>
    body {
            font-family: Times New Roman, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f8f8;
        }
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
    font-family: 'Agbalumo';font-size: 30px;
    color: #800707;
    text-decoration: none;
}

/* User Icon (Right) */
.user-area {
    display: flex;
    align-items: center;
}

.profile-link img {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    cursor: pointer;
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
    color: #b30000; /* Accent color */
}

/* Mobile Menu Toggle */
.menu-toggle {
    display: none; /* Hidden on desktop */
    flex-direction: column;
    justify-content: space-between;
    width: 30px;
    height: 25px;
    background: none;
    border: none;
    cursor: pointer;
    padding: 0;
    position: absolute;
    right: 60px; /* Align near the user icon */
    top: 50%;
    transform: translateY(-50%);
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
        display: flex; /* Show on mobile */
    }

    .nav {
        position: absolute;
        top: 100%;
        left: 0;
        width: 250px; /* Adjust width */
        background-color: #FCE4E4;
        box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);
        padding: 1rem;
        display: none;
        flex-direction: column;
        gap: 10px;
    }

 nav ul {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }

    nav ul li {
        width: 100%;
    }

    nav ul li a {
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
}

    .seller-list {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        margin-left:40px;
        
    }

    .seller-card {
       border: 1px solid #800707;
    background-color: #fce4e4;
    padding: 10px;
    text-align: center;
    width: 150px;
    word-wrap: break-word;  /* Allows long words to wrap */
    overflow-wrap: break-word;
        
    }

    .seller-card img {
        border-radius: 50%;
        width: 80px;
        height: 80px;
        object-fit: cover;
    }

    .btn {
        display: block;
        background: #800707;
        color: white;
        padding: 3px;
        text-decoration: none;
        margin-top: 5px;
        border-radius: 5px;
    }

    .search-bar {
        margin-bottom: 20px;
    }
    </style>
</head>
<header>
    <div class="header-container">
        <!-- Closet Culture Logo (Left) -->
        <h1 class="logo"><a href="/index">Closet Culture</a></h1>

        <!-- Mobile Menu Toggle (Hamburger) -->
        <button class="menu-toggle" aria-label="Toggle menu">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <!-- Navigation (Center) -->
        <nav class="nav">
            <ul class="nav-links">
                <li><a href="/index">Home</a></li>
                <li><a href="/marketplace">Shop</a></li>
                <li><a href="/sellers">Sellers</a></li>
                <li><a href="/brands">Closets</a></li>
            </ul>
        </nav>

        <!-- User Icon (Right) -->
        <div class="user-area">
            <?php 
            if (isset($_SESSION['username'])) {
                echo '<a href="/profile" class="profile-link"><img src="/uploads/user.png" alt="User Profile"></a>';
            } else {
                echo '<a href="/register" class="profile-link"><img src="/uploads/user.png" alt="Register"></a>';
            }
            ?>
        </div>
    </div>
</header>

<body>

<h2>Meet Our Sellers</h2>

<form method="GET" action="">
    <input type="text" name="search" placeholder="Search sellers..." class="search-bar">
    <button type="submit">Search</button>
</form>

<?php
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$query = "SELECT id, username, profile_picture FROM users";
if (!empty($search)) {
    $query .= " WHERE username LIKE '%$search%'";
}

$result = $conn->query($query);

if ($result->num_rows > 0): ?>
    <div class="seller-list">
        <?php while ($user = $result->fetch_assoc()): ?>
            <div class="seller-card">
                <?php 
                    $profilePicture = !empty($user['profile_picture']) && $user['profile_picture'] !== 'default-profile.png' 
                        ? htmlspecialchars($user['profile_picture']) 
                        : 'uploads/icon.jpg'; 
                ?>
                <img src="<?php echo $profilePicture; ?>" alt="Profile Picture">
                <p><?php echo htmlspecialchars($user['username']); ?></p>
                <a href="user.php?id=<?php echo $user['id']; ?>" class="btn">View Seller</a>
            </div>
        <?php endwhile; ?>
    </div>
<?php else: ?>
    <p>No sellers found.</p>
<?php endif; ?>

    <script>
document.addEventListener("DOMContentLoaded", function () {
    const menuToggle = document.querySelector(".menu-toggle");
    const nav = document.querySelector(".nav");

    menuToggle.addEventListener("click", function () {
        nav.classList.toggle("active");
        menuToggle.classList.toggle("open"); // Animates the hamburger to an "X"
    });
});

</script>
</body>
</html>
