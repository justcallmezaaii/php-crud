<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit; 
}

$id = $_GET['id'];

// Fetch booking (MySQLi)
$stmt = $conn->prepare("SELECT * FROM bookings WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$booking = $stmt->get_result()->fetch_assoc();

// Fetch users
$users = $conn->query("SELECT id, username FROM users");

// Fetch services
$services = $conn->query("SELECT id, name FROM services");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_POST['user_id'];
    $service_id = $_POST['service_id'];
    $date = $_POST['date'];
    $time = $_POST['time'];

    $update = $conn->prepare("UPDATE bookings SET user_id=?, service_id=?, date=?, time=? WHERE id=?");
    $update->bind_param("iissi", $user_id, $service_id, $date, $time, $id);
    $update->execute();

    header("Location: bookings.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Booking</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">

<h2>Edit Booking</h2>

<form method="post">

    <label>User:</label>
    <select name="user_id" class="form-control mb-3" required>
        <?php while($u = $users->fetch_assoc()): ?>
            <option value="<?= $u['id'] ?>" 
                <?= $u['id'] == $booking['user_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($u['username']) ?>
            </option>
        <?php endwhile; ?>
    </select>

    <label>Service:</label>
    <select name="service_id" class="form-control mb-3" required>
        <?php while($s = $services->fetch_assoc()): ?>
            <option value="<?= $s['id'] ?>" 
                <?= $s['id'] == $booking['service_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($s['name']) ?>
            </option>
        <?php endwhile; ?>
    </select>

    <label>Date:</label>
    <input 
        type="date" 
        name="date" 
        value="<?= $booking['date'] ?>" 
        class="form-control mb-3" 
        required>

    <label>Time:</label>
    <input 
        type="time" 
        name="time" 
        value="<?= $booking['time'] ?>" 
        class="form-control mb-3" 
        required>

    <button class="btn btn-warning">Update</button>
    <a href="bookings.php" class="btn btn-secondary">Cancel</a>
</form>

</body>
</html>