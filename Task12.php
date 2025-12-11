<?php
// TASK 12: JSON Reading Exercise
echo "<h1>Task 12: Read JSON File</h1>";
echo "<hr>";

// Define the JSON file path
$jsonFile = 'products.json';

// Check if the file exists
if (file_exists($jsonFile)) {
    echo "<h3>Reading from: <code>" . $jsonFile . "</code></h3>";
    
    // Read the JSON file
    $jsonData = file_get_contents($jsonFile);
    
    // Convert JSON to PHP array
    $products = json_decode($jsonData, true);
    
    if ($products === null) {
        echo "<div style='background: #f8d7da; padding: 15px; color: #721c24; border: 2px solid #dc3545;'>";
        echo "Error: Could not decode JSON data";
        echo "</div>";
    } else {
        // Display the products
        echo "<h3>Available Products:</h3>";
        echo "<table border='1' cellpadding='10' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr style='background: #4CAF50; color: white;'>";
        echo "<th>Product ID</th>";
        echo "<th>Product Name</th>";
        echo "<th>Price (₹)</th>";
        echo "</tr>";
        
        $totalPrice = 0;
        $productCount = count($products);
        
        foreach ($products as $index => $product) {
            echo "<tr>";
            echo "<td>" . ($index + 1) . "</td>";
            echo "<td><strong>" . htmlspecialchars($product['name']) . "</strong></td>";
            echo "<td style='text-align: right;'>₹ " . number_format($product['price'], 2) . "</td>";
            echo "</tr>";
            
            $totalPrice += $product['price'];
        }
        
        echo "<tr style='background: #f2f2f2; font-weight: bold;'>";
        echo "<td colspan='2'>Total Products: " . $productCount . "</td>";
        echo "<td style='text-align: right;'>₹ " . number_format($totalPrice, 2) . "</td>";
        echo "</tr>";
        
        echo "</table>";
        
        // Show raw JSON data
        echo "<h4>Raw JSON Data:</h4>";
        echo "<div style='background: #f8f9fa; padding: 15px; border: 1px solid #ddd; font-family: monospace;'>";
        echo htmlspecialchars($jsonData);
        echo "</div>";
    }
} else {
    echo "<div style='background: #fff3cd; padding: 15px; color: #856404; border: 2px solid #ffc107;'>";
    echo "<p><strong>Note:</strong> File <code>products.json</code> not found.</p>";
    echo "<p>Please create a file named <code>products.json</code> in the same folder with this content:</p>";
    echo "<pre>";
    echo '[{"name": "Keyboard", "price": 1500},{"name": "Mouse", "price": 700}]';
    echo "</pre>";
    echo "</div>";
}
?>