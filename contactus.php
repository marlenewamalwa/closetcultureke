<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4223257272637019"
     crossorigin="anonymous"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Closet Culture</title>
    <style>
        /* General styles */
        body {
            font-family: Times New Roman;
            margin: 0;
            padding: 0;
            line-height: 1.6;
            color: #333;
        }

        h1, h2, h3 {
            color: #800707;
        }

        a {
            color: #800707;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        /* Container */
        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #FCE4E4;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        /* Header */
        header {
            text-align: center;
            padding: 10px 0;
        }

        header h1 {
            font-size: 2.5em;
            margin: 0;
        }

        /* Form */
        form {
            margin-top: 20px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }

        input, textarea {
            width: 90%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        input[type="submit"] {
            background-color: #800707;
            color: #fff;
            border: none;
            cursor: pointer;
            font-size: 1em;
        }

        input[type="submit"]:hover {
            background-color: #a50a0a;
        }

        .contact-info {
            margin-top: 20px;
        }

        .contact-info p {
            margin: 5px 0;
        }
        /* Footer */
        footer {
    background-color: #800707;
    color: white;
    padding: 20px 0;
    text-align: center;
}

footer nav ul {
    display: flex;
    justify-content: center;
    gap: 30px;
}

footer nav ul li a {
    color: white;
    font-size: 14px;
}

footer p {
    margin-bottom: 10px;
}
    </style>
</head>
<body>

<div class="container">
    

    <form action="process_contact.php" method="POST">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" placeholder="Enter your full name" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" placeholder="Enter your email address" required>

        <label for="message">Message:</label>
        <textarea id="message" name="message" rows="5" placeholder="Write your message here" required></textarea>

        <input type="submit" value="Send Message">
    </form>

    <div class="contact-info">
        <h2>Our Contact Information</h2>
        <p><strong>Email:</strong> closetcultureke@gmail.com</p>
        <p><strong>Phone:</strong> +254 758 814 018</p>
        <p><strong>Address:</strong> Nairobi, Kenya</p>
    </div>
</div>
<footer>
        <p>&copy; 2025 Closet Culture. All rights reserved.</p>
        <nav>
            <ul>
                <li><a href="privacypolicy.php">Privacy Policy</a></li>
                <li><a href="terms.php">Terms & Conditions</a></li>
                <li><a href="contactus.php">Contact Us</a></li>
            </ul>
        </nav>
    </footer>
    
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
