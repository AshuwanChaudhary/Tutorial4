<?php
// TASK 7: Basic Form Validation
echo "<h1>Task 7: Basic Form Validation</h1>";
echo "<hr>";

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $fullName = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    
    // Check if fields are empty
    if (empty($fullName) || empty($email)) {
        // Show error in red
        echo "<div style='background: #ffebee; padding: 20px; border: 2px solid #f44336; color: #c62828;'>";
        echo "<h3>Error!</h3>";
        echo "<p>Please fill in all required fields:</p>";
        echo "<ul>";
        
        if (empty($fullName)) {
            echo "<li>Full Name is required</li>";
        }
        
        if (empty($email)) {
            echo "<li>Email is required</li>";
        }
        
        echo "</ul>";
        echo "</div>";
    } else {
        // Show success in green
        echo "<div style='background: #e8f5e8; padding: 20px; border: 2px solid #4CAF50; color: #2e7d32;'>";
        echo "<h3>Success!</h3>";
        echo "<p>All good! All fields are filled.</p>";
        echo "<p><strong>Full Name:</strong> " . htmlspecialchars($fullName) . "</p>";
        echo "<p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>";
        echo "</div>";
    }
    
    echo "<br><a href='task7.php'>Try Again</a>";
} else {
    // Show the form
    ?>
    <form method="POST" action="" style="max-width: 500px;">
        <h3>Enter Your Details</h3>
        
        <div style="margin-bottom: 20px;">
            <label for="full_name"><strong>Full Name *</strong></label><br>
            <input type="text" id="full_name" name="full_name" 
                   placeholder="Enter your full name" 
                   style="width: 100%; padding: 10px; margin-top: 5px;">
        </div>
        
        <div style="margin-bottom: 20px;">
            <label for="email"><strong>Email Address *</strong></label><br>
            <input type="email" id="email" name="email" 
                   placeholder="Enter your email" 
                   style="width: 100%; padding: 10px; margin-top: 5px;">
        </div>
        
        <p style="color: #666; font-size: 14px;">* Required fields</p>
        
        <button type="submit" style="padding: 12px 24px; background: #2196F3; color: white; border: none; cursor: pointer; font-size: 16px;">
            Submit Form
        </button>
    </form>
    
    <div style="background: #fff3e0; padding: 15px; margin-top: 20px; border-left: 4px solid #ff9800;">
        <h4>Validation Rules:</h4>
        <ul>
            <li>Both fields must be filled</li>
            <li>Empty fields show red error message</li>
            <li>All filled fields show green success message</li>
        </ul>
    </div>
    <?php
}
?>