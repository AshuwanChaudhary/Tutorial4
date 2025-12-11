<?php
// TASK 5: Count the Number of Vowels
echo "<h1>Task 5: Count Vowels in a Sentence</h1>";
echo "<hr>";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sentence = $_POST['sentence'];
    
    echo "<h3>Your Sentence:</h3>";
    echo "<p style='background: #e8f4fc; padding: 10px;'>" . htmlspecialchars($sentence) . "</p>";
    
    // Convert to lowercase for easier checking
    $lowerSentence = strtolower($sentence);
    
    // Define vowels
    $vowels = ['a', 'e', 'i', 'o', 'u'];
    $vowelCount = 0;
    $foundVowels = [];
    
    // Check each character
    echo "<h4>Vowel Analysis:</h4>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Character</th><th>Is Vowel?</th><th>Vowel Count</th></tr>";
    
    for ($i = 0; $i < strlen($lowerSentence); $i++) {
        $char = $lowerSentence[$i];
        $isVowel = in_array($char, $vowels);
        
        if ($isVowel) {
            $vowelCount++;
            if (!in_array($char, $foundVowels)) {
                $foundVowels[] = $char;
            }
        }
        
        echo "<tr>";
        echo "<td>" . $sentence[$i] . "</td>";
        echo "<td>" . ($isVowel ? "Yes" : "No") . "</td>";
        echo "<td>" . $vowelCount . "</td>";
        echo "</tr>";
    }
    
    echo "</table>";
    
    echo "<h3 style='color: green;'>Result:</h3>";
    echo "<p>Total vowels found: <strong>" . $vowelCount . "</strong></p>";
    
    if (!empty($foundVowels)) {
        echo "<p>Vowels present: " . implode(', ', $foundVowels) . "</p>";
    }
    
    echo "<br><a href='task5.php'>Try another sentence</a>";
} else {
    ?>
    <form method="POST" action="">
        <label for="sentence"><strong>Enter a sentence:</strong></label><br><br>
        <textarea id="sentence" name="sentence" rows="4" cols="50" placeholder="Type any sentence here..." required></textarea><br><br>
        <button type="submit">Count Vowels</button>
    </form>
    
    <div style="background: #f5f5f5; padding: 15px; margin-top: 20px; border-left: 4px solid #4CAF50;">
        <h4>What this program does:</h4>
        <ul>
            <li>Counts vowels: a, e, i, o, u (both uppercase and lowercase)</li>
            <li>Shows each character and whether it's a vowel</li>
            <li>Displays the total vowel count</li>
        </ul>
        <p><strong>Example:</strong> "Hello World" has 3 vowels (e, o, o)</p>
    </div>
    <?php
}
?>