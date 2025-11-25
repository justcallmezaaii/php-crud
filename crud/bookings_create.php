<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit; 
}

// Fetch users
$users = $conn->query("SELECT id, username FROM users");

// Fetch services (correct column is 'name')
$services = $conn->query("SELECT id, name FROM services");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_POST['user_id'];
    $service_id = $_POST['service_id'];
    $date = $_POST['date'];
    $time = $_POST['time'];

    $stmt = $conn->prepare("INSERT INTO bookings (user_id, service_id, date, time) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiss", $user_id, $service_id, $date, $time);
    $stmt->execute();

    header("Location: bookings.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Booking</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">

<h2>Add Booking</h2>

<form method="post">
    <!-- USERS -->
    <label>User:</label>
    <select name="user_id" class="form-control mb-3" required>
        <option value="">Select User</option>
        <?php while ($u = $users->fetch_assoc()): ?>
            <option value="<?= $u['id'] ?>">
                <?= htmlspecialchars($u['username']) ?>
            </option>
        <?php endwhile; ?>
    </select>

    <!-- SERVICES -->
    <label>Service:</label>
    <select name="service_id" class="form-control mb-3" required>
        <option value="">Select Service</option>
        <?php while ($s = $services->fetch_assoc()): ?>
            <option value="<?= $s['id'] ?>">
                <?= htmlspecialchars($s['name']) ?>
            </option>
        <?php endwhile; ?>
    </select>

    <!-- DATE -->
    <label>Date:</label>
    <input type="date" name="date" class="form-control mb-3" required>

    <!-- TIME -->
    <label>Time:</label>
    <input type="time" name="time" class="form-control mb-3" required>

    <button class="btn btn-success">Save</button>
    <a href="bookings.php" class="btn btn-secondary">Cancel</a>
</form>

</body>
</html>