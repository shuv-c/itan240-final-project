<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evergreen Café - Menu Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-green-50 min-h-screen font-sans text-gray-800">

    <header class="bg-green-900 text-white py-6 px-4 text-center shadow-lg">
        <h1 class="text-3xl font-bold tracking-wide">EVERGREEN CAFÉ</h1>
        <p class="italic text-green-200 text-sm mt-1">Menu Manager</p>
    </header>

    <main class="max-w-4xl mx-auto p-6">

        <!-- Add Item Form -->
        <section class="bg-white rounded-xl shadow-md p-6 mb-8">
            <h2 class="text-2xl font-semibold text-green-900 mb-4">Add a New Menu Item</h2>
            <form method="post" action="update_result.php" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Item Name</label>
                    <input type="text" name="item" required
                        class="w-full border border-green-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-600">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Size</label>
                    <input type="text" name="size" required
                        class="w-full border border-green-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-600">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Price ($)</label>
                    <input type="number" name="price" step="0.01" min="0" required
                        class="w-full border border-green-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-600">
                </div>
                <button type="submit"
                    class="bg-green-700 hover:bg-green-800 text-white font-semibold py-2 px-6 rounded-lg transition">
                    Add Item
                </button>
            </form>
        </section>

        <!-- Current Menu Table -->
        <section class="bg-white rounded-xl shadow-md p-6">
            <h2 class="text-2xl font-semibold text-green-900 mb-4">Current Menu</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full border-collapse">
                    <thead class="bg-green-900 text-white">
                        <tr>
                            <th class="px-4 py-2 text-left">ID</th>
                            <th class="px-4 py-2 text-left">Item</th>
                            <th class="px-4 py-2 text-left">Size</th>
                            <th class="px-4 py-2 text-left">Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $conn = new mysqli("localhost", "root", "", "evergreen");
                            if ($conn->connect_error) {
                                die("Connection failed: " . $conn->connect_error);
                            }

                            $result = $conn->query("SELECT id, item, size, price FROM menu ORDER BY id");
                            if ($result && $result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    echo '<tr class="even:bg-green-50 hover:bg-green-100 transition">'
                                        . '<td class="px-4 py-2 border-b border-green-100">' . $row["id"] . '</td>'
                                        . '<td class="px-4 py-2 border-b border-green-100">' . $row["item"] . '</td>'
                                        . '<td class="px-4 py-2 border-b border-green-100">' . $row["size"] . '</td>'
                                        . '<td class="px-4 py-2 border-b border-green-100">$' . number_format($row["price"], 2) . '</td>'
                                        . '</tr>';
                                }
                            } else {
                                echo '<tr><td colspan="4" class="px-4 py-2 text-center text-gray-500">No items in the menu yet.</td></tr>';
                            }
                            $conn->close();
                        ?>
                    </tbody>
                </table>
            </div>
        </section>

    </main>

    <footer class="bg-green-900 text-green-100 py-4 text-center text-sm mt-8">
        <p>Student: Shuvam Prasai</p>
        <p>&copy; Evergreen Café 2026 — student-designed and student-run</p>
    </footer>

</body>
</html>