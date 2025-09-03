<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>About Us - Rental Cars</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <!-- Navbar -->
    <div class="nav">
        <div class="logo"><a href="index.php">Rental Car</a></div>
        <div>
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <?php if (isset($_SESSION['user'])): ?>
                <a href="book.php">Book</a>
                <?php if ($_SESSION['user']['role'] == 'admin'): ?>
                    <a href="admin.php">Admin</a>
                <?php endif; ?>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </div>
    </div>

    <!-- About Section -->
    <div class="container">
        <h1>About Us</h1>
        <div class="about-content" style="display: flex; flex-wrap: wrap; align-items: center; gap: 20px;">
            <div class="about-text" style="flex: 1; min-width: 250px;">
                <h2>Who We Are</h2>
                <p>
                    Welcome to our Rental Car System! Your trusted source for quality services and solutions..
                </p>
                <p>
                    With our easy online booking, flexible pricing, and customer-focused service, renting a car has
                    never been easier.
                </p>
            </div>
            <div class="about-image" style="flex: 1; min-width: 250px; text-align: center;">
                <img src="images/bippen.jpeg" alt="Rental Cars" style="width: 100%; max-width: 250px; border-radius: 10px; object-fit: cover;">
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="footer-container">
            <p>&copy; <?= date('Y') ?> Rental Car System. All rights reserved.</p>
            <p>Contact: <a href="mailto:bippenk5@gmail.com">bippenk5@gmail.com</a></p>
        </div>
    </footer>
</body>

</html>