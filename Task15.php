<?php
// TASK 15: Generate a Random 6-Digit OTP
echo "<h1>Task 15: Random OTP Generator</h1>";
echo "<hr>";

// Generate 6-digit OTP
$otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

echo "<div style='text-align: center;'>";
echo "<h2>Your OTP Code</h2>";
echo "<div style='font-size: 48px; font-weight: bold; color: #007bff; letter-spacing: 10px; margin: 20px 0;'>";
echo $otp;
echo "</div>";
echo "<p style='color: #666;'>Valid for this session only</p>";
echo "</div>";

// Show OTP breakdown
echo "<h3>OTP Generation Details:</h3>";
echo "<table border='1' cellpadding='10' style='border-collapse: collapse; width: 100%;'>";
echo "<tr><th>Component</th><th>Value</th><th>Description</th></tr>";
echo "<tr><td>Generated OTP</td><td><strong>" . $otp . "</strong></td><td>6-digit random number</td></tr>";
echo "<tr><td>OTP Length</td><td>" . strlen($otp) . " digits</td><td>Always 6 digits</td></tr>";
echo "<tr><td>Minimum Value</td><td>000000</td><td>Lowest possible OTP</td></tr>";
echo "<tr><td>Maximum Value</td><td>999999</td><td>Highest possible OTP</td></tr>";
echo "<tr><td>Generation Time</td><td>" . date("H:i:s") . "</td><td>Time when OTP was generated</td></tr>";
echo "</table>";

// Generate multiple OTPs for demonstration
echo "<h3>Sample OTPs (For Demonstration):</h3>";
echo "<div style='background: #f8f9fa; padding: 15px;'>";
echo "<table style='width: 100%;'>";
echo "<tr>";
for ($i = 0; $i < 5; $i++) {
    $sampleOtp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    echo "<td style='padding: 10px; text-align: center; border: 1px solid #ddd;'>";
    echo "<div style='font-size: 20px; font-weight: bold;'>" . $sampleOtp . "</div>";
    echo "<small>Sample " . ($i + 1) . "</small>";
    echo "</td>";
}
echo "</tr>";
echo "</table>";
echo "</div>";

// How to use OTP
echo "<h3>How OTP Generation Works:</h3>";
echo "<div style='background: #e8f4f8; padding: 15px; border-left: 4px solid #007bff;'>";
echo "<ol>";
echo "<li><strong>random_int(0, 999999)</strong> - Generates random number between 0 and 999999</li>";
echo "<li><strong>str_pad(..., 6, '0', STR_PAD_LEFT)</strong> - Ensures number is exactly 6 digits by adding leading zeros if needed</li>";
echo "<li><strong>Result</strong> - A 6-digit OTP like 123456 or 045789</li>";
echo "</ol>";
echo "</div>";

// Regenerate OTP button
echo "<div style='margin-top: 30px; text-align: center;'>";
echo "<form method='POST' action=''>";
echo "<button type='submit' name='regenerate' style='padding: 15px 30px; background: #28a745; color: white; border: none; font-size: 18px; cursor: pointer;'>";
echo "Generate New OTP";
echo "</button>";
echo "</form>";
echo "<p style='margin-top: 10px; color: #666;'>Click the button to generate a new OTP</p>";
echo "</div>";

// Show PHP code
echo "<h3>PHP Code Used:</h3>";
echo "<div style='background: #2d2d2d; color: #f8f8f2; padding: 15px; font-family: monospace;'>";
echo htmlspecialchars('
<?php
// Generate 6-digit OTP
$otp = str_pad(random_int(0, 999999), 6, \'0\', STR_PAD_LEFT);
echo "Your OTP: " . $otp;
?>
');
echo "</div>";
?>