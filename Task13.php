<?php
// TASK 13: Registration Preview Only Screen
echo "<h1>Task 13: Registration Preview</h1>";
echo "<hr>";

// Function to check password strength
function checkPasswordStrength($password) {
    $strength = "Weak";
    
    if (strlen($password) >= 8) {
        $hasNumber = preg_match('/[0-9]/', $password);
        $hasSpecial = preg_match('/[!@#$%^&*(),.?":{}|<>]/', $password);
        $hasUpper = preg_match('/[A-Z]/', $password);
        $hasLower = preg_match('/[a-z]/', $password);
        
        $score = 0;
        if ($hasNumber) $score++;
        if ($hasSpecial) $score++;
        if ($hasUpper) $score++;
        if ($hasLower) $score++;
        if (strlen($password) >= 12) $score++;
        
        if ($score >= 4) {
            $strength = "Strong";
        } elseif ($score >= 2) {
            $strength = "Medium";
        }
    }
    
    return $strength;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    $errors = [];
    
    // Name validation
    if (empty($name)) {
        $errors[] = "Name is required";
    } elseif (strlen($name) < 2) {
        $errors[] = "Name must be at least 2 characters";
    }
    
    // Email validation
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    // Password validation
    if (empty($password)) {
        $errors[] = "Password is required";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters";
    }
    
    // Confirm password validation
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match";
    }
    
    // Display errors or preview
    if (!empty($errors)) {
        echo "<div style='background: #f8d7da; padding: 20px; border: 3px solid #dc3545;'>";
        echo "<h3 style='color: #721c24;'>Please fix these errors:</h3>";
        echo "<ul>";
        foreach ($errors as $error) {
            echo "<li>" . $error . "</li>";
        }
        echo "</ul>";
        echo "</div>";
        
        echo "<br><a href='task13.php'>Go Back</a>";
    } else {
        // All validations passed - Show preview
        echo "<h2>Registration Preview</h2>";
        echo "<div style='background: #e8f7e8; padding: 25px; border: 3px solid #28a745; border-radius: 5px;'>";
        
        echo "<h3>Submitted Information:</h3>";
        echo "<table style='width: 100%; border-collapse: collapse;'>";
        echo "<tr><td style='padding: 10px; width: 200px;'><strong>Name:</strong></td><td>" . htmlspecialchars($name) . "</td></tr>";
        echo "<tr><td style='padding: 10px;'><strong>Email:</strong></td><td>" . htmlspecialchars($email) . "</td></tr>";
        echo "<tr><td style='padding: 10px;'><strong>Password:</strong></td><td>••••••••</td></tr>";
        
        // Check password strength
        $passwordStrength = checkPasswordStrength($password);
        $strengthColor = "";
        if ($passwordStrength == "Strong") {
            $strengthColor = "green";
        } elseif ($passwordStrength == "Medium") {
            $strengthColor = "orange";
        } else {
            $strengthColor = "red";
        }
        
        echo "<tr><td style='padding: 10px;'><strong>Password Strength:</strong></td>";
        echo "<td><span style='color: " . $strengthColor . "; font-weight: bold;'>" . $passwordStrength . "</span></td></tr>";
        
        echo "</table>";
        echo "</div>";
        
        echo "<div style='margin-top: 20px; padding: 15px; background: #f8f9fa; border: 1px solid #ddd;'>";
        echo "<h4>Note:</h4>";
        echo "<p>This is only a preview. No data has been saved to the database.</p>";
        echo "<p>If all information is correct, you would typically click a 'Confirm Registration' button to proceed.</p>";
        echo "</div>";
        
        echo "<div style='margin-top: 20px;'>";
        echo "<button onclick=\"window.location.href='task13.php'\" style='padding: 10px 20px; background: #6c757d; color: white; border: none; cursor: pointer;'>Back to Form</button>";
        echo "<button style='padding: 10px 20px; background: #28a745; color: white; border: none; cursor: pointer; margin-left: 10px;'>Confirm Registration (Demo)</button>";
        echo "</div>";
    }
} else {
    // Show the form
    ?>
    <form method="POST" action="" style="max-width: 600px;">
        <h3>Registration Form</h3>
        
        <div style="margin-bottom: 20px;">
            <label><strong>Full Name:</strong></label><br>
            <input type="text" name="name" placeholder="Enter your full name" 
                   style="width: 100%; padding: 10px; margin-top: 5px;" required>
        </div>
        
        <div style="margin-bottom: 20px;">
            <label><strong>Email Address:</strong></label><br>
            <input type="email" name="email" placeholder="Enter your email" 
                   style="width: 100%; padding: 10px; margin-top: 5px;" required>
        </div>
        
        <div style="margin-bottom: 20px;">
            <label><strong>Password:</strong></label><br>
            <input type="password" name="password" placeholder="Create a password" 
                   style="width: 100%; padding: 10px; margin-top: 5px;" required>
            <small style="color: #666;">Minimum 6 characters</small>
        </div>
        
        <div style="margin-bottom: 20px;">
            <label><strong>Confirm Password:</strong></label><br>
            <input type="password" name="confirm_password" placeholder="Confirm your password" 
                   style="width: 100%; padding: 10px; margin-top: 5px;" required>
        </div>
        
        <button type="submit" style="padding: 12px 30px; background: #007bff; color: white; 
                border: none; font-size: 16px; cursor: pointer;">
            Show Preview
        </button>
        <button type="reset" style="padding: 12px 30px; background: #6c757d; color: white; 
                border: none; font-size: 16px; cursor: pointer; margin-left: 10px;">
            Clear Form
        </button>
    </form>
    
    <div style="background: #f0f8ff; padding: 15px; margin-top: 20px; border-left: 4px solid #007bff;">
        <h4>Instructions:</h4>
        <ol>
            <li>Fill in all fields</li>
            <li>Click "Show Preview" to see registration preview</li>
            <li>Password strength is automatically evaluated</li>
            <li>This is a preview only - no data is saved</li>
        </ol>
        
        <h4>Password Strength Criteria:</h4>
        <ul>
            <li><strong>Weak:</strong> Less than 8 characters or missing complexity</li>
            <li><strong>Medium:</strong> 8+ characters with 2-3 complexity factors</li>
            <li><strong>Strong:</strong> 8+ characters with 4+ complexity factors (numbers, special chars, uppercase, lowercase)</li>
        </ul>
    </div>
    <?php
}
?>