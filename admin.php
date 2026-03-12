<?php

session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

include "db.php";

$query = "SELECT * FROM brochure_leads ORDER BY id ASC";
$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>

</head>

<body class="bg-gray-200">


    <!-- Navbar -->
    <div class="w-full bg-[#1978F2] shadow-md">

        <div class="px-6 py-4 flex items-center justify-between">

            <div></div>

            <h1 class="text-white text-xl md:text-2xl font-semibold">
                Admin Dashboard
            </h1>

            <a href="logout.php"
                class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded-full">
                Logout
            </a>

        </div>

    </div>


    <!-- Main Content -->
    <div class="p-6">

        <div class="bg-white rounded-lg shadow p-6">

            <h2 class="text-xl font-semibold mb-4">
                Client Leads
            </h2>


            <div class="overflow-x-auto">

                <table class="min-w-full border border-gray-200">

                    <thead class="bg-gray-100">

                        <tr>

                            <th class="px-4 py-3 border">ID</th>
                            <th class="px-4 py-3 border">Name</th>
                            <th class="px-4 py-3 border">Email</th>
                            <th class="px-4 py-3 border">Phone</th>
                            <th class="px-4 py-3 border">Date</th>
                            <th class="px-4 py-3 border">Action</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php

                        while ($row = mysqli_fetch_assoc($result)) {

                        ?>

                            <tr class="text-center hover:bg-gray-50">

                                <td class="px-4 py-2 border"><?php echo $row['id']; ?></td>

                                <td class="px-4 py-2 border"><?php echo $row['name']; ?></td>

                                <td class="px-4 py-2 border"><?php echo $row['email']; ?></td>

                                <td class="px-4 py-2 border"><?php echo $row['phone']; ?></td>

                                <td class="px-4 py-2 border"><?php echo $row['created_at']; ?></td>

                                <td class="px-4 py-2 border">

                                    <a href="delete_lead.php?id=<?php echo $row['id']; ?>"
                                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-1 rounded">
                                        Delete
                                    </a>

                                </td>

                            </tr>

                        <?php
                        }
                        ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</body>

</html>