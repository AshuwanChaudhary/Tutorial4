<?php
// TASK 8: Manual Email Format Check
echo "<h1>Task 8: Manual Email Validation</h1>";
echo "<hr>";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    
    echo "<h3>Checking Email: <code>" . htmlspecialchars($email) . "</code></h3>";
    
    // Manual validation rules
    $hasAtSymbol = strpos($email, '@') !== false;
    $hasDot = strpos($email, '.') !== false;
    $atNotFirst = strpos($email, '@') !== 0;
    
    echo "<h4>Validation Results:</h4>";
    echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
    echo "<tr><th>Rule</th><th>Required</th><th>Status</th></tr>";
    
    echo "<tr>";
    echo "<td>Contains '@' symbol</td>";
    echo "<td>Yes</td>";
    echo "<td>" . ($hasAtSymbol ? "Pass" : "Fail") . "</td>";
    echo "</tr>";
    
    echo "<tr>";
    echo "<td>Contains '.' symbol</td>";
    echo "<td>Yes</td>";
    echo "<td>" . ($hasDot ? "Pass" : "Fail") . "</td>";
    echo "</tr>";
    
    echo "<tr>";
    echo "<td>'@' is not first character</td>";
    echo "<td>Yes</td>";
    echo "<td>" . ($atNotFirst ? "Pass" : "Fail") . "</td>";
    echo "</tr>";
    
    echo "</table>";
    
    echo "<h3>Final Result:</h3>";
    
    if ($hasAtSymbol && $hasDot && $atNotFirst) {
        echo "<div style='background: #d4edda; padding: 15px; border: 2px solid #28a745;'>";
        echo "<p style='color: #155724;'><strong>Email format looks correct!</strong></p>";
        echo "</div>";
    } else {
        echo "<div style='background: #f8d7da; padding: 15px; border: 2px solid #dc3545;'>";
        echo "<p style='color: #721c24;'><strong>Email format incorrect (basic check).</strong></p>";
        echo "<p>Reasons:</p>";
        echo "<ul>";
        if (!$hasAtSymbol) echo "<li>Missing '@' symbol</li>";
        if (!$hasDot) echo "<li>Missing '.' symbol</li>";
        if (!$atNotFirst) echo "<li>'@' cannot be the first character</li>";
        echo "</ul>";
        echo "</div>";
    }
    
    echo "<br><a href='task8.php'>Check Another Email</a>";
} else {
    ?>
    <form method="POST" action="">
        <h3>Enter Email to Validate:</h3>
        <input type="text" name="email" placeholder="example@domain.com" 
               style="width: 300px; padding: 10px; font-size: 16px;" required>
        <button type="submit" style="padding: 10px 20px; font-size: 16px;">Validate Email</button>
    </form>
    
    <div style="background: #e8f4f8; padding: 15px; margin-top: 20px;">
        <h4>Validation Rules:</h4>
        <ol>
            <li>Must contain '@' symbol</li>
            <li>Must contain '.' symbol</li>
            <li>'@' cannot be the first character</li>
        </ol>
        <p><strong>Examples:</strong></p>
        <ul>
            <li>Valid: user@example.com</li>
            <li>Invalid: @example.com (missing username)</li>
            <li>Invalid: user@example (missing domain extension)</li>
            <li>Invalid: userexample.com (missing @)</li>
        </ul>
    </div>
    <?php
}
?>