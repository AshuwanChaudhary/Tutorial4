<?php
// TASK 9: Password Rule Validator
echo "<h1>Task 9: Password Strength Validator</h1>";
echo "<hr>";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $password = $_POST['password'];
    
    echo "<h3>Checking Password: <code>" . htmlspecialchars($password) . "</code></h3>";
    
    // Define rules
    $rules = [];
    
    // Rule 1: Minimum 8 characters
    $rules['min_length'] = strlen($password) >= 8;
    
    // Rule 2: At least one number
    $rules['has_number'] = preg_match('/[0-9]/', $password);
    
    // Rule 3: At least one special character
    $rules['has_special'] = preg_match('/[!@#$%^&*(),.?":{}|<>]/', $password);
    
    echo "<h4>Password Rules Check:</h4>";
    echo "<table border='1' cellpadding='10' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr style='background: #f2f2f2;'><th>Rule</th><th>Description</th><th>Status</th></tr>";
    
    echo "<tr>";
    echo "<td><strong>Length</strong></td>";
    echo "<td>Minimum 8 characters</td>";
    echo "<td>" . ($rules['min_length'] ? 
         "Pass (" . strlen($password) . " chars)" : 
         "Fail (" . strlen($password) . " chars)") . "</td>";
    echo "</tr>";
    
    echo "<tr>";
    echo "<td><strong>Number</strong></td>";
    echo "<td>At least one number (0-9)</td>";
    echo "<td>" . ($rules['has_number'] ? "Pass" : "Fail") . "</td>";
    echo "</tr>";
    
    echo "<tr>";
    echo "<td><strong>Special Character</strong></td>";
    echo "<td>At least one special character (!@#$% etc.)</td>";
    echo "<td>" . ($rules['has_special'] ? "Pass" : "Fail") . "</td>";
    echo "</tr>";
    
    echo "</table>";
    
    echo "<h3>Overall Result:</h3>";
    
    $all_passed = $rules['min_length'] && $rules['has_number'] && $rules['has_special'];
    
    if ($all_passed) {
        echo "<div style='background: #d4edda; padding: 20px; border: 3px solid #28a745;'>";
        echo "<h3 style='color: #155724;'>Strong Password!</h3>";
        echo "<p>Your password meets all security requirements.</p>";
        echo "</div>";
    } else {
        echo "<div style='background: #f8d7da; padding: 20px; border: 3px solid #dc3545;'>";
        echo "<h3 style='color: #721c24;'>Weak Password</h3>";
        echo "<p>Your password needs improvement:</p>";
        echo "<ul>";
        if (!$rules['min_length']) echo "<li>Must be at least 8 characters long</li>";
        if (!$rules['has_number']) echo "<li>Must contain at least one number (0-9)</li>";
        if (!$rules['has_special']) echo "<li>Must contain at least one special character (!@#$%^&* etc.)</li>";
        echo "</ul>";
        
        echo "<h4>Tips for a strong password:</h4>";
        echo "<ul>";
        echo "<li>Use a mix of uppercase and lowercase letters</li>";
        echo "<li>Include numbers and special characters</li>";
        echo "<li>Avoid common words or patterns</li>";
        echo "</ul>";
        echo "</div>";
    }
    
    echo "<br><a href='task9.php'>Test Another Password</a>";
} else {
    ?>
    <form method="POST" action="">
        <h3>Test Your Password Strength:</h3>
        <input type="password" name="password" placeholder="Enter your password" 
               style="width: 300px; padding: 10px; font-size: 16px;" required>
        <button type="submit" style="padding: 10px 20px; font-size: 16px;">Check Password</button>
        <button type="button" onclick="document.querySelector('[name=password]').type = 
               document.querySelector('[name=password]').type === 'password' ? 'text' : 'password'"
               style="padding: 10px 20px; font-size: 16px; background: #6c757d;">
               Show/Hide
        </button>
    </form>
    
    <div style="background: #fff3cd; padding: 15px; margin-top: 20px; border: 1px solid #ffc107;">
        <h4>Password Requirements:</h4>
        <ol>
            <li><strong>Minimum 8 characters</strong> - Longer is better</li>
            <li><strong>At least one number</strong> - Example: 0, 1, 2, 3, 4, 5, 6, 7, 8, 9</li>
            <li><strong>At least one special character</strong> - Example: ! @ # $ % ^ & * ( )</li>
        </ol>
        <p><strong>Examples:</strong></p>
        <ul>
            <li>Strong: Passw0rd@123</li>
            <li>Weak: password (no number, no special character)</li>
            <li>Weak: pass123 (no special character)</li>
            <li>Weak: pass@ (too short, no number)</li>
        </ul>
    </div>
    <?php
}
?>