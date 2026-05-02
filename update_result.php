<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evergreen Café - Update Result</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-green-50 min-h-screen font-sans text-gray-800">

    <header class="bg-green-900 text-white py-6 px-4 text-center shadow-lg">
        <h1 class="text-3xl font-bold tracking-wide">EVERGREEN CAFÉ</h1>
        <p class="italic text-green-200 text-sm mt-1">Update Result</p>
    </header>

    <main class="max-w-2xl mx-auto p-6">
        <section class="bg-white rounded-xl shadow-md p-8 text-center">
            <?php
                if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["item"], $_POST["size"], $_POST["price"])) {
                    $conn = new mysqli("localhost", "root", "", "evergreen");
                    if ($conn->connect_error) {
                        die("Connection failed: " . $conn->connect_error);
                    }

                    $item = $conn->real_escape_string($_POST["item"]);
                    $size = $conn->real_escape_string($_POST["size"]);
                    $price = (float)$_POST["price"];

                    $sql = "INSERT INTO menu (item, size, price)
                            VALUES ('$item', '$size', $price)";

                    if ($conn->query($sql) === TRUE) {
                        echo '<div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded-lg mb-4">';
                        echo "<p class='text-lg font-semibold'>Success!</p>";
                        echo "<p>'$item' was added to the menu.</p>";
                        echo '</div>';
                    } else {
                        echo '<div class="bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded-lg mb-4">';
                        echo "<p class='text-lg font-semibold'>Error</p>";
                        echo "<p>" . $conn->error . "</p>";
                        echo '</div>';
                    }

                    $conn->close();
                } else {
                    echo '<div class="bg-yellow-100 border border-yellow-400 text-yellow-800 px-4 py-3 rounded-lg mb-4">';
                    echo "<p class='text-lg font-semibold'>No Data Submitted</p>";
                    echo "<p>Please use the form on the Menu page to add a new item.</p>";
                    echo '</div>';
                }
            ?>
            <a href="menu.php"
                class="inline-block bg-green-700 hover:bg-green-800 text-white font-semibold py-2 px-6 rounded-lg transition mt-4">
                &larr; Back to Menu
            </a>
        </section>
    </main>

    <footer class="bg-green-900 text-green-100 py-4 text-center text-sm mt-8">
        <p>Student: Shuvam Prasai</p