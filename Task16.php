<?php
// TASK 16: Simple Login Validation
echo "<h1>Task 16: Simple Login System</h1>";
echo "<hr>";

// Define valid credentials
$validUsername = "admin";
$validPassword = "1234@admin";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    
    echo "<h3>Login Attempt:</h3>";
    echo "<div style='background: #f8f9fa; padding: 15px; border: 1px solid #ddd;'>";
    echo "<p><strong>Username:</strong> " . htmlspecialchars($username) . "</p>";
    echo "<p><strong>Password:</strong> " . str_repeat('•', strlen($password)) . "</p>";
    echo "</div>";
    
    // Validate credentials
    if ($username === $validUsername && $password === $validPassword) {
        echo "<div style='background: #d4edda; padding: 25px; border: 3px solid #28a745; margin-top: 20px;'>";
        echo "<h2 style='color: #155724;'>Welcome Admin!</h2>";
        echo "<p>Login successful. You have been granted administrator access.</p>";
        
        echo "<h4>Admin Dashboard:</h4>";
        echo "<div style='background: white; padding: 15px; margin: 10px 0; border: 1px solid #ccc;'>";
        echo "<ul>";
        echo "<li>Manage Users</li>";
        echo "<li>View System Reports</li>";
        echo "<li>Configure Settings</li>";
        echo "<li>Access Logs</li>";
        echo "</ul>";
        echo "</div>";
        
        echo "</div>";
    } else {
        echo "<div style='background: #f8d7da; padding: 25px; border: 3px solid #dc3545; margin-top: 20px;'>";
        echo "<h2 style='color: #721c24;'>Invalid Credentials</h2>";
        echo "<p>Login failed. Please check your username and password.</p>";
        
        echo "<h4>Possible Issues:</h4>";
        echo "<ul>";
        if ($username !== $validUsername) {
            echo "<li>Incorrect username</li>";
        }
        if ($password !== $validPassword) {
            echo "<li>Incorrect password</li>";
        }
        echo "</ul>";
        
        echo "<p><strong>Valid Credentials for Testing:</strong></p>";
        echo "<ul>";
        echo "<li>Username: <code>admin</code></li>";
        echo "<li>Password: <code>1234@admin</code></li>";
        echo "</ul>";
        
        echo "</div>";
    }
    
    echo "<div style='margin-top: 20px;'>";
    echo "<button onclick=\"window.location.href='task16.php'\" style='padding: 10px 20px; background: #007bff; color: white; border: none; cursor: pointer;'>";
    echo "Back to Login";
    echo "</button>";
    echo "</div>";
} else {
    // Show the login form
    ?>
    <div style="max-width: 400px; margin: 0 auto; background: white; padding: 30px; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
        <h2 style="text-align: center; color: #333;">Login Form</h2>
        
        <form method="POST" action="">
            <div style="margin-bottom: 20px;">
                <label><strong>Username:</strong></label><br>
                <input type="text" name="username" placeholder="Enter username" 
                       style="width: 100%; padding: 12px; margin-top: 5px; border: 1px solid #ddd; border-radius: 4px;"
                       required>
            </div>
            
            <div style="margin-bottom: 25px;">
                <label><strong>Password:</strong></label><br>
                <input type="password" name="password" placeholder="Enter password" 
                       style="width: 100%; padding: 12px; margin-top: 5px; border: 1px solid #ddd; border-radius: 4px;"
                       required>
            </div>
            
            <button type="submit" style="width: 100%; padding: 12px; background: #007bff; color: white; 
                    border: none; border-radius: 4px; font-size: 16px; cursor: pointer;">
                Login
            </button>
        </form>
        
        <div style="margin-top: 20px; text-align: center;">
            <p style="color: #666; font-size: 14px;">Demo Credentials:</p>
            <p style="background: #f8f9fa; padding: 10px; border-radius: 4px;">
                <strong>Username:</strong> admin<br>
                <strong>Password:</strong> 1234@admin
            </p>
        </div>
    </div>
    
    <div style="background: #f8f9fa; padding: 20px; margin-top: 30px; border-top: 1px solid #ddd;">
        <h3>How This Login System Works:</h3>
        <ol>
            <li>User enters username and password</li>
            <li>System compares with predefined valid credentials</li>
            <li>If both match: Shows "Welcome Admin" message</li>
            <li>If either is wrong: Shows "Invalid Credentials" message</li>
            <li>Simple validation without database connection</li>
        </ol>
        
        <h4>Security Notes:</h4>
        <ul>
            <li>This is a basic demonstration only</li>
            <li>Real applications should use password hashing</li>
            <li>Real applications should connect to a database</li>
            <li>Real applications should implement session management</li>
            <li>Never hardcode credentials in production</li>
        </ul>
    </div>
    <?php
}
?>