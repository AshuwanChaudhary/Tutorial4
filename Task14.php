<?php
// TASK 14: Convert Array to JSON
echo "<h1>Task 14: Convert Array to JSON</h1>";
echo "<hr>";

// Define the array
$data = [
    "username" => "student123",
    "role" => "learner",
    "active" => true,
    "courses" => ["PHP", "JavaScript", "Database"],
    "progress" => 75.5,
    "joined_date" => "2024-01-15"
];

echo "<h3>Original PHP Array:</h3>";
echo "<div style='background: #e8f4f8; padding: 15px; border: 1px solid #007bff;'>";
echo "<pre>";
print_r($data);
echo "</pre>";
echo "</div>";

// Convert array to JSON
$jsonString = json_encode($data);

echo "<h3>Converted JSON String:</h3>";
echo "<div style='background: #e8f7e8; padding: 15px; border: 1px solid #28a745;'>";
echo "<pre>";
echo htmlspecialchars($jsonString);
echo "</pre>";
echo "</div>";

// Pretty print JSON
$prettyJson = json_encode($data, JSON_PRETTY_PRINT);

echo "<h3>Pretty Printed JSON:</h3>";
echo "<div style='background: #fff3cd; padding: 15px; border: 1px solid #ffc107;'>";
echo "<pre>";
echo htmlspecialchars($prettyJson);
echo "</pre>";
echo "</div>";

// Show JSON details
echo "<h3>JSON Details:</h3>";
echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
echo "<tr><th>Property</th><th>Value</th></tr>";
echo "<tr><td>JSON String Length</td><td>" . strlen($jsonString) . " characters</td></tr>";
echo "<tr><td>JSON Data Type</td><td>" . gettype($jsonString) . "</td></tr>";
echo "<tr><td>Original Data Type</td><td>" . gettype($data) . "</td></tr>";
echo "<tr><td>JSON Encode Successful</td><td>" . ($jsonString !== false ? "Yes" : "No") . "</td></tr>";
echo "</table>";

echo "<h3>JSON Decode Back to Array:</h3>";
$decodedArray = json_decode($jsonString, true);
echo "<div style='background: #f8f9fa; padding: 15px; border: 1px solid #6c757d;'>";
echo "<pre>";
print_r($decodedArray);
echo "</pre>";
echo "</div>";

echo "<div style='margin-top: 20px; padding: 15px; background: #f0f0f0;'>";
echo "<h4>What this demonstrates:</h4>";
echo "<ol>";
echo "<li>Creating a PHP associative array</li>";
echo "<li>Converting array to JSON string using <code>json_encode()</code></li>";
echo "<li>Displaying JSON string on webpage</li>";
echo "<li>Pretty printing JSON for readability</li>";
echo "<li>Converting JSON back to array using <code>json_decode()</code></li>";
echo "</ol>";
echo "</div>";
?>