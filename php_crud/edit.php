<?php include 'db.php'; ?>

<?php
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM users WHERE id=$id");
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo+Play:wght@400;700&family=Share+Tech+Mono&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Cairo Play', sans-serif;
            color: white;
        }
        input[type=text],
        input[type=email] {
            color: #423E3E !important;
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: none;
            outline: none;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
        }
        input[type=submit] {
            background-color: #2563eb;
            color: white;
            padding: 10px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
        }
        input[type=submit]:hover {
            background-color: #1d4ed8;
        }
    </style>
</head>
<body class="min-h-screen bg-gray-900 p-8">
    <div class="max-w-2xl mx-auto bg-gray-800 p-8 rounded-lg shadow-md">
        <header class="mb-10 text-center">
            <h1 class="text-4xl font-bold mb-2">Edit User</h1>
            <a href="index.php" class="text-blue-400 hover:text-blue-300 text-sm">← Back to Users</a>
        </header>

        <form method="POST" class="space-y-6">
            <div>
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="<?= $row['name']; ?>" required>
            </div>
            <div>
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= $row['email']; ?>" required>
            </div>
            <div>
                <label for="phone">Phone</label>
                <input type="text" id="phone" name="phone" value="<?= $row['phone']; ?>" required>
            </div>
            <div class="flex justify-end">
                <input type="submit" name="update" value="Update">
            </div>
        </form>
    </div>
</body>
</html>

<?php
if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $sql = "UPDATE users SET name='$name', email='$email', phone='$phone' WHERE id=$id";
    if ($conn->query($sql)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>
