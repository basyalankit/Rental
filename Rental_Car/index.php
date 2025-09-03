<?php
session_start();
require "db.php";
$cars = $conn->query("SELECT * FROM cars");
?>
<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="style.css">
    <title>Rental Cars</title>
</head>

<body>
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

    <!-- Main Content -->
    <div class="container">
        <h1>Available Cars</h1>
        <div class="car-grid">
            <?php while ($car = $cars->fetch_assoc()): ?>
                <div class="card">
                    <img src="images/<?= $car['image'] ?>" alt="<?= $car['name'] ?>" class="car-img">
                    <div class="card-body">
                        <h3 class="car-title"><?= $car['name'] ?></h3>
                        <p class="car-price">$<?= $car['price'] ?>/day</p>
                        <?php if (isset($_SESSION['user'])): ?>
                            <a href="book.php?car_id=<?= $car['id'] ?>" class="btn">Book Now</a>
                        <?php else: ?>
                            <a href="login.php" class="btn">Login to Book</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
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