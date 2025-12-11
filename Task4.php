<?php
// TASK 4: Reverse a String Without Built-in Functions
echo "<h1>Task 4: Reverse a String</h1>";
echo "<hr>";

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $word = $_POST['word'];
    
    echo "<h3>Original Word: <span style='color: blue;'>" . $word . "</span></h3>";
    
    // Method 1: Manual reversal using loop
    $reversed = "";
    $length = strlen($word);
    
    echo "<h4>Step-by-Step Reversal:</h4>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Step</th><th>Character</th><th>Result So Far</th></tr>";
    
    for ($i = $length - 1; $i >= 0; $i--) {
        $reversed .= $word[$i];
        $step = $length - $i;
        echo "<tr>";
        echo "<td>" . $step . "</td>";
        echo "<td>" . $word[$i] . "</td>";
        echo "<td>" . $reversed . "</td>";
        echo "</tr>";
    }
    
    echo "</table>";
    
    echo "<h3 style='color: green;'>Reversed Word: " . $reversed . "</h3>";
    
    echo "<br><a href='task4.php'>Try another word</a>";
} else {
    // Show the form
    ?>
    <form method="POST" action="">
        <label for="word">Enter a word to reverse:</label><br>
        <input type="text" id="word" name="word" placeholder="Enter any word" required>
        <button type="submit">Reverse It!</button>
    </form>
    
    <p><small>Examples: "hello", "php", "programming"</small></p>
    
    <div style="background: #f0f0f0; padding: 10px; margin-top: 20px;">
        <h4>How it works:</h4>
        <ol>
            <li>Takes your word (e.g., "hello")</li>
            <li>Starts from the last letter ('o')</li>
            <li>Adds each letter to a new string</li>
            <li>Result: "hello" → "olleh"</li>
        </ol>
    </div>
    <?php
}
?>