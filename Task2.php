<?php
// TASK 2: Temperature Decision Program
echo "<h1>Task 2: Temperature Decision Program</h1>";
echo "<hr>";

// Set temperature value (you can change this)
$temperature = 22; // Try changing to 10, 25, or 35

echo "Current Temperature: <strong>" . $temperature . "°C</strong><br><br>";

// Check temperature and display message
if ($temperature < 15) {
    echo "Feeling: <span style='color: blue;'>❄️ Cold</span>";
} elseif ($temperature <= 30) {
    echo "Feeling: <span style='color: orange;'>🌤️ Warm</span>";
} else {
    echo "Feeling: <span style='color: red;'>🔥 Hot</span>";
}

// Simple explanation
echo "<br><br><small><em>Rules:<br>";
echo "- Below 15°C: Cold<br>";
echo "- 15°C to 30°C: Warm<br>";
echo "- Above 30°C: Hot</em></small>";
?>