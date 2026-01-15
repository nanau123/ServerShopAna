<?php
// Create cart table if not exists
$host = "localhost";
$username = "root";
$password = "";

$conn = new mysqli($host, $username, $password, "db_ecommerce");

// Create cart table
$sql = "CREATE TABLE IF NOT EXISTS cart (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NOT NULL,
    product_id INT(11) NOT NULL,
    quantity INT(11) NOT NULL DEFAULT 1,
    size VARCHAR(10) DEFAULT 'M',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "✅ Cart table created successfully<br>";
    
    // Check if table has data
    $check_sql = "SELECT COUNT(*) as count FROM cart";
    $result = $conn->query($check_sql);
    $row = $result->fetch_assoc();
    echo "📊 Cart items count: " . $row['count'] . "<br>";
    
    // Show all cart items
    $show_sql = "SELECT * FROM cart";
    $result = $conn->query($show_sql);
    echo "<pre>";
    while ($row = $result->fetch_assoc()) {
        print_r($row);
    }
    echo "</pre>";
    
} else {
    echo "❌ Error creating cart table: " . $conn->error . "<br>";
}

$conn->close();
?>
