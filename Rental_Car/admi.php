<?php
session_start();
require "db.php";

// Only admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    die("<h2 style='text-align:center;color:red;margin-top:50px'>Access Denied. Admins only.</h2>");
}

// Add car
if (isset($_POST['add_car'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $image = $_POST['image'];

    $stmt = $conn->prepare("INSERT INTO cars (name, price, image) VALUES (?,?,?)");
    $stmt->bind_param("sds", $name, $price, $image);
    $stmt->execute();
    header("Location: admin.php");
    exit;
}

// Approve / Delete
if (isset($_GET['approve'])) {
    $id = intval($_GET['approve']);
    $conn->query("UPDATE cars SET approved = 1 WHERE id = $id");
    header("Location: admin.php");
    exit;
}
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM cars WHERE id = $id");
    header("Location: admin.php");
    exit;
}

$cars = $conn->query("SELECT * FROM cars ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>

<head>
    <title>Admin Panel</title>
    <style>
        body {
            font-family: Arial;
            background: #f0f4f8;
            margin: 20px;
        }

        h1 {
            text-align: center;
            color: #0b3d91;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        th,
        td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #0b3d91;
            color: #fff;
        }

        tr:hover {
            background: #f1f1f1;
        }

        img {
            max-width: 100px;
            border-radius: 6px;
        }

        .btn {
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            color: #fff;
            margin: 2px;
            display: inline-block;
        }

        .approve {
            background: #10b981;
        }

        .delete {
            background: #ef4444;
        }

        .status-approved {
            color: #10b981;
            font-weight: bold;
        }

        .status-pending {
            color: #f59e0b;
            font-weight: bold;
        }

        form {
            margin-bottom: 20px;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        form input {
            padding: 10px;
            margin-right: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        form button {
            padding: 10px 16px;
            border: none;
            border-radius: 6px;
            background: #0b3d91;
            color: #fff;
            font-weight: bold;
            cursor: pointer;
        }

        .top-nav {
            margin-bottom: 20px;
            text-align: center;
        }

        .top-nav a {
            display: inline-block;
            margin: 0 10px;
            padding: 10px 16px;
            border-radius: 8px;
            background: #0b3d91;
            color: #fff;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="container">

        <div class="top-nav">
            <a href="index.php">Home</a>
            <a href="logout.php">Logout</a>
        </div>

        <h1>Admin Panel - Manage Cars</h1>

        <form method="post">
            <input type="text" name="name" placeholder="Car Name" required>
            <input type="number" step="0.01" name="price" placeholder="Price per day" required>
            <input type="text" name="image" placeholder="Image filename (e.g., car.jpg)">
            <button name="add_car" type="submit">Add Car</button>
        </form>

        <table>
            <tr>
                <th>Car</th>
                <th>Price</th>
                <th>Image</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php while ($car = $cars->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($car['name']) ?></td>
                    <td>$<?= htmlspecialchars($car['price']) ?>/day</td>
                    <td><img src="images/<?= htmlspecialchars($car['image']) ?>" alt="<?= htmlspecialchars($car['name']) ?>"></td>
                    <td class="<?= $car['approved'] ? 'status-approved' : 'status-pending' ?>">
                        <?= $car['approved'] ? 'Approved ✅' : 'Pending ⏳' ?>
                    </td>
                    <td>
                        <?php if (!$car['approved']): ?>
                            <a class="btn approve" href="?approve=<?= $car['id'] ?>">Approve</a>
                        <?php endif; ?>
                        <a class="btn delete" href="?delete=<?= $car['id'] ?>" onclick="return confirm('Delete this car?')">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>

    </div>
</body>

</html>