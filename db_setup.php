<?php
    $conn = new mysqli("localhost", "root", "");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "CREATE DATABASE IF NOT EXISTS evergreen";
    if ($conn->query($sql) === TRUE) {
        echo "<p>Database 'evergreen' created successfully.</p>";
    } else {
        echo "<p>Error: " . $conn->error . "</p>";
    }

    $conn->select_db("evergreen");

    $sql = "CREATE TABLE IF NOT EXISTS menu (
        id INT AUTO_INCREMENT PRIMARY KEY,
        item VARCHAR(100) NOT NULL,
        size VARCHAR(20) NOT NULL,
        price FLOAT NOT NULL
    )";
    if ($conn->query($sql) === TRUE) {
        echo "<p>Table 'menu' created successfully.</p>";
    } else {
        echo "<p>Error: " . $conn->error . "</p>";
    }
    /*
    $items = [
        ["Fresh Brewed Coffee", "Small", 2.30],
        ["Fresh Brewed Coffee", "Medium", 2.75],
        ["Fresh Brewed Coffee", "Large", 3.00],
        ["Americano", "Small", 2.90],
        ["Americano", "Medium", 3.30],
        ["Americano", "Large", 3.50],
        ["Cappuccino / Latte", "Small", 3.50],
        ["Cappuccino / Latte", "Medium", 4.25],
        ["Cappuccino / Latte", "Large", 4.55],
        ["Flat White", "Small", 3.50],
        ["Chai Latte", "Small", 3.65],
        ["Chai Latte", "Medium", 4.50],
        ["Chai Latte", "Large", 4.75],
        ["Caramel Macchiato", "Small", 4.25],
        ["Caramel Macchiato", "Medium", 4.75],
        ["Caramel Macchiato", "Large", 5.00],
        ["Hot Chocolate", "Small", 2.80],
        ["Hot Chocolate", "Medium", 3.25],
        ["Hot Chocolate", "Large", 3.50],
        ["Iced Coffee", "Small", 2.35],
        ["Iced Coffee", "Medium", 2.80],
        ["Iced Coffee", "Large", 3.25],
        ["Iced Latte", "Small", 3.75],
        ["Iced Latte", "Medium", 4.25],
        ["Iced Latte", "Large", 4.75],
        ["Iced Herbal Tea", "Small", 2.25],
        ["Iced Herbal Tea", "Medium", 2.75],
        ["Iced Herbal Tea", "Large", 3.25],
        ["Frappuccino", "Medium", 5.00],
    ];
    foreach ($items as $row) {
        $item = $conn->real_escape_string($row[0]);
        $size = $conn->real_escape_string($row[1]);
        $price = (float)$row[2];
        $conn->query(
            "INSERT INTO menu (item, size, price) VALUES ('$item','$size',$price)"
        );
    }
    echo "<p>Menu items imported.</p>";
     */
    $conn->close();
    
?>