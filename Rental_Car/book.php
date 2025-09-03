<?php
session_start();
require "db.php";
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $car_id = $_POST['car_id'];
    $start  = $_POST['start'];
    $end    = $_POST['end'];
    $uid    = $_SESSION['user']['id'];

    $stmt = $conn->prepare("INSERT INTO bookings(user_id,car_id,start_date,end_date) VALUES(?,?,?,?)");
    $stmt->bind_param("iiss", $uid, $car_id, $start, $end);
    $stmt->execute();
    echo "Booking done!";
}
$cars = $conn->query("SELECT * FROM cars");
?>
<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="style.css">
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
    <div class="container">
        <h2>Book a Car</h2>
        <form method="post">
            <label>Choose Car</label>
            <select name="car_id">
                <?php while ($car = $cars->fetch_assoc()): ?>
                    <option value="<?= $car['id'] ?>"><?= $car['name'] ?></option>
                <?php endwhile; ?>
            </select>
            <label>Start Date</label>
            <input type="date" name="start" required>
            <label>End Date</label>
            <input type="date" name="end" required>
            <button type="submit">Book</button>
        </form>
    </div>
</body>

</html>