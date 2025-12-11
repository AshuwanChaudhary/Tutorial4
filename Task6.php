<?php
// TASK 6: User Info Preview Form
echo "<h1>Task 6: User Information Preview</h1>";
echo "<hr>";

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $name = trim($_POST['name']);
    $age = trim($_POST['age']);
    $language = trim($_POST['language']);
    
    // Simple validation
    $errors = [];
    
    if (empty($name)) {
        $errors[] = "Name is required";
    }
    
    if (empty($age)) {
        $errors[] = "Age is required";
    } elseif (!is_numeric($age) || $age < 1 || $age > 120) {
        $errors[] = "Please enter a valid age (1-120)";
    }
    
    if (empty($language)) {
        $errors[] = "Favorite programming language is required";
    }
    
    // Display errors or preview
    if (!empty($errors)) {
        echo "<div style='background: #ffe6e6; padding: 15px; border: 1px solid red;'>";
        echo "<h3 style='color: red;'>Please fix these errors:</h3>";
        echo "<ul>";
        foreach ($errors as $error) {
            echo "<li>" . $error . "</li>";
        }
        echo "</ul>";
        echo "</div>";
    } else {
        // Show preview
        echo "<h2 style='color: green;'>User Information Preview</h2>";
        echo "<div style='background: #e8f7e8; padding: 20px; border: 2px solid green;'>";
        echo "<h3>Submitted Information:</h3>";
        echo "<p><strong>Name:</strong> " . htmlspecialchars($name) . "</p>";
        echo "<p><strong>Age:</strong> " . htmlspecialchars($age) . " years</p>";
        echo "<p><strong>Favorite Programming Language:</strong> " . htmlspecialchars($language) . "</p>";
        echo "</div>";
        
        echo "<p style='margin-top: 20px;'><em>Note: This is only a preview. No data is saved.</em></p>";
    }
    
    echo "<br><a href='task6.php'>Go Back</a>";
} else {
    // Show the form
    ?>
    <form method="POST" action="" style="max-width: 500px;">
        <h3>Enter Your Information</h3>
        
        <div style="margin-bottom: 15px;">
            <label for="name"><strong>Full Name:</strong></label><br>
            <input type="text" id="name" name="name" placeholder="Enter your name" style="width: 100%; padding: 8px;">
        </div>
        
        <div style="margin-bottom: 15px;">
            <label for="age"><strong>Age:</strong></label><br>
            <input type="number" id="age" name="age" min="1" max="120" placeholder="Enter your age" style="width: 100%; padding: 8px;">
        </div>
        
        <div style="margin-bottom: 15px;">
            <label for="language"><strong>Favorite Programming Language:</strong></label><br>
            <input type="text" id="language" name="language" placeholder="e.g., PHP, Python, JavaScript" style="width: 100%; padding: 8px;">
        </div>
        
        <button type="submit" style="padding: 10px 20px; background: #4CAF50; color: white; border: none; cursor: pointer;">Show Preview</button>
        <button type="reset" style="padding: 10px 20px; background: #f44336; color: white; border: none; cursor: pointer;">Clear Form</button>
    </form>
    
    <div style="background: #f0f8ff; padding: 15px; margin-top: 20px; border: 1px solid #ccc;">
        <h4>Instructions:</h4>
        <ol>
            <li>Fill in all fields</li>
            <li>Click "Show Preview" to see your information</li>
            <li>Data is validated before showing preview</li>
            <li>No data is saved to database</li>
        </ol>
    </div>
    <?php
}
?>