<?php include 'db.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add User</title>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo+Play:wght@400;700&family=Share+Tech+Mono&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Cairo Play', sans-serif;
            color: white;
        }
        input[type=text],
        input[type=email],
        input[type=number] {
            color: #423E3E !important;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
        }
        input[type=submit] {
            cursor: pointer;
        }
    </style>
</head>

<body class="min-h-screen bg-gray-900 p-8 flex items-center justify-center">
    <div class="bg-gray-800 p-8 rounded-lg shadow-md w-full max-w-md">
        <header class="mb-8 text-center">
            <h1 class="text-4xl font-bold mb-2">Add New User</h1>
            <a href="index.php" class="text-blue-400 hover:text-blue-300 text-sm">← Back to User List</a>
        </header>

        <form method="POST" class="space-y-6">
            <div>
                <label for="name">Name:</label>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    required 
                    class="w-full p-2 rounded bg-gray-100 text-gray-900 focus:ring-2 focus:ring-blue-400 outline-none">
            </div>

            <div>
                <label for="email">Email:</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    required 
                    class="w-full p-2 rounded bg-gray-100 text-gray-900 focus:ring-2 focus:ring-blue-400 outline-none">
            </div>

            <div>
                <label for="phone">Phone:</label>
                <input 
                    type="text" 
                    id="phone" 
                    name="phone" 
                    required 
                    class="w-full p-2 rounded bg-gray-100 text-gray-900 focus:ring-2 focus:ring-blue-400 outline-none">
            </div>

            <div class="text-center">
                <input 
                    type="submit" 
                    name="save" 
                    value="Save" 
                    class="bg-blue-500 hover:bg-blue-400 text-white px-6 py-2 rounded font-semibold transition duration-200">
            </div>
        </form>
    </div>
</body>
</html>

<?php
if (isset($_POST['save'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $sql = "INSERT INTO users (name, email, phone) VALUES ('$name', '$email', '$phone')";
    if ($conn->query($sql)) {
        header("Location: index.php");
        exit;
    } else {
        echo "<p class='text-red-400 text-center mt-4'>Error: " . $conn->error . "</p>";
    }
}
?>
