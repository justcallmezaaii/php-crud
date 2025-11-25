<?php include 'db.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>PHP CRUD Example</title>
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
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #dcdcdc;
            text-align: center;
            padding: 10px;
        }
        th {
            background-color: #1f2937; /* gray-800 */
            font-weight: 700;
        }
        td {
            background-color: #374151; /* gray-700 */
        }
        tr:hover td {
            background-color: #4b5563; /* gray-600 */
            transition: background-color 0.2s ease-in-out;
        }
        a {
            color: #93c5fd; /* light blue */
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body class="min-h-screen bg-gray-900 p-8">
    <div class="max-w-4xl mx-auto"> 
        <div class="bg-gray-800 p-6 rounded-lg shadow-md">
            
            <header class="mb-8 text-center">
                <h1 class="text-4xl font-bold mb-4">User List</h1>
                <p class="text-gray-400">ZAIREN V. LAPID | CIT17 - WEB INFORMATION SYSTEM</p>
                <a href="add.php" class="inline-block px-4 py-2 bg-sky-950/50 rounded-md text-gray-200 hover:bg-sky-900/70 transition">Add New User</a>
            </header>

            <table class="rounded-md overflow-hidden text-sm">
                <thead>
                    <tr class="bg-gray-700 text-white">
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = $conn->query("SELECT * FROM users");
                    while($row = $result->fetch_assoc()):
                    ?>
                    <tr>
                        <td><?= $row['id']; ?></td>
                        <td><?= $row['name']; ?></td>
                        <td><?= $row['email']; ?></td>
                        <td><?= $row['phone']; ?></td>
                        <td>
                            <a href="edit.php?id=<?= $row['id']; ?>" class="hover:text-blue-300">Edit</a> |
                            <a href="delete.php?id=<?= $row['id']; ?>" onclick="return confirm('Delete this record?');" class="hover:text-red-300">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

        </div>
    </div>
</body>
</html>
