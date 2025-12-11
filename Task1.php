<?php
// TASK 1: Basic Output & Conditional Logic
echo "<h1>Task 1: Basic Output & Conditional Logic</h1>";
echo "<hr>";

// 1. Print your name
echo "My Name: Ashuwan Chaudhary<br>";

// 2. Print today's date
$todayDate = date("F j, Y"); // Format: Month Day, Year
echo "Today's Date: " . $todayDate . "<br>";

// 3. Check morning/afternoon/evening
$currentHour = date("H"); // Get current hour in 24-hour format

if ($currentHour < 12) {
    echo "It's Morning time!";
} elseif ($currentHour < 18) {
    echo "It's Afternoon time!";
} else {
    echo "It's Evening time!";
}

// Show the current hour for reference
echo "<br><small>(Current hour: " . $currentHour . ":00)</small>";
?>