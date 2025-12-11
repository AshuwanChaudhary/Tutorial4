<?php
// TASK 10: Simple Calculator
echo "<h1>Task 10: Simple Calculator</h1>";
echo "<hr>";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];
    $operation = $_POST['operation'];
    
    echo "<h3>Calculation:</h3>";
    echo "<p><strong>" . htmlspecialchars($num1) . " " . htmlspecialchars($operation) . " " . htmlspecialchars($num2) . "</strong></p>";
    
    // Validate inputs
    if (!is_numeric($num1) || !is_numeric($num2)) {
        echo "<div style='background: #f8d7da; padding: 15px; color: #721c24; border: 2px solid #dc3545;'>";
        echo "Error: Please enter valid numbers!";
        echo "</div>";
    } else {
        // Perform calculation using switch
        $result = 0;
        $error = "";
        
        switch ($operation) {
            case '+':
                $result = $num1 + $num2;
                break;
            case '-':
                $result = $num1 - $num2;
                break;
            case '*':
                $result = $num1 * $num2;
                break;
            case '/':
                if ($num2 == 0) {
                    $error = "Cannot divide by zero!";
                } else {
                    $result = $num1 / $num2;
                }
                break;
            default:
                $error = "Invalid operation selected!";
        }
        
        if ($error) {
            echo "<div style='background: #f8d7da; padding: 15px; color: #721c24; border: 2px solid #dc3545;'>";
            echo $error;
            echo "</div>";
        } else {
            echo "<div style='background: #d4edda; padding: 20px; color: #155724; border: 3px solid #28a745;'>";
            echo "<h3>Result: " . $result . "</h3>";
            echo "</div>";
            
            // Show calculation details
            echo "<div style='background: #e8f4f8; padding: 15px; margin-top: 15px;'>";
            echo "<h4>Calculation Details:</h4>";
            echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
            echo "<tr><th>Operation</th><th>Symbol</th><th>Formula</th></tr>";
            echo "<tr><td>Addition</td><td>+</td><td>num1 + num2</td></tr>";
            echo "<tr><td>Subtraction</td><td>-</td><td>num1 - num2</td></tr>";
            echo "<tr><td>Multiplication</td><td>*</td><td>num1 × num2</td></tr>";
            echo "<tr><td>Division</td><td>/</td><td>num1 ÷ num2</td></tr>";
            echo "</table>";
            echo "</div>";
        }
    }
    
    echo "<br><a href='task10.php'>New Calculation</a>";
} else {
    ?>
    <form method="POST" action="" style="max-width: 500px;">
        <h3>Enter Numbers and Operation:</h3>
        
        <div style="margin-bottom: 15px;">
            <label><strong>First Number:</strong></label><br>
            <input type="number" step="any" name="num1" placeholder="Enter first number" 
                   style="width: 100%; padding: 10px; font-size: 16px;" required>
        </div>
        
        <div style="margin-bottom: 15px;">
            <label><strong>Operation:</strong></label><br>
            <select name="operation" style="width: 100%; padding: 10px; font-size: 16px;" required>
                <option value="">-- Select Operation --</option>
                <option value="+">Addition (+)</option>
                <option value="-">Subtraction (-)</option>
                <option value="*">Multiplication (×)</option>
                <option value="/">Division (÷)</option>
            </select>
        </div>
        
        <div style="margin-bottom: 15px;">
            <label><strong>Second Number:</strong></label><br>
            <input type="number" step="any" name="num2" placeholder="Enter second number" 
                   style="width: 100%; padding: 10px; font-size: 16px;" required>
        </div>
        
        <button type="submit" style="padding: 12px 30px; background: #2196F3; color: white; 
                border: none; font-size: 18px; cursor: pointer; width: 100%;">
            Calculate
        </button>
    </form>
    
    <div style="background: #f8f9fa; padding: 15px; margin-top: 20px; border: 1px solid #ddd;">
        <h4>How it works:</h4>
        <ul>
            <li>Enter two numbers</li>
            <li>Select an operation (+, -, ×, ÷)</li>
            <li>Uses <code>switch</code> statement to perform calculation</li>
            <li>Handles division by zero error</li>
            <li>Shows detailed result</li>
        </ul>
        <p><strong>Examples:</strong></p>
        <ul>
            <li>10 + 5 = 15</li>
            <li>10 - 5 = 5</li>
            <li>10 * 5 = 50</li>
            <li>10 / 5 = 2</li>
        </ul>
    </div>
    <?php
}
?>