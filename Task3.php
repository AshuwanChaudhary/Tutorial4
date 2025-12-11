<?php
// TASK 3: Multiplication Table Generator
echo "<h1>Task 3: Multiplication Table Generator</h1>";
echo "<hr>";

// Check if form was submitted
if (isset($_GET['number'])) {
    $number = $_GET['number'];
    
    echo "<h3>Multiplication Table for: " . $number . "</h3>";
    echo "<table border='1' cellpadding='10'>";
    
    // Loop from 1 to 10
    for ($i = 1; $i <= 10; $i++) {
        $result = $number * $i;
        echo "<tr>";
        echo "<td>" . $number . " × " . $i . "</td>";
        echo "<td>=</td>";
        echo "<td><strong>" . $result . "</strong></td>";
        echo "</tr>";
    }
    
    echo "</table>";
    echo "<br><a href='task3.php'>Try another number</a>";
} else {
    // Show the form if no number is submitted
    ?>
    <form method="GET" action="">
        <label for="number">Enter a number:</label>
        <input type="number" id="number" name="number" required>
        <button type="submit">Generate Table</button>
    </form>
    
    <p><small>Example: Enter 5 to see 5×1=5, 5×2=10, etc.</small></p>
    <?php
}
?>