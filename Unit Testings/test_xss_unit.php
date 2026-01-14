<?php
echo "<html>
<head>
    <title>XSS Protection Unit Tests</title>
    <style>
        body { font-family: Arial; padding: 30px; background: #f5f5f5; }
        .test { 
            background: white; 
            padding: 20px; 
            margin: 15px 0; 
            border-radius: 8px; 
            border-left: 5px solid #2196F3;
        }
        .pass { border-left-color: #4CAF50; }
        .fail { border-left-color: #f44336; }
        h1 { color: #333; }
        h3 { margin: 0 0 10px 0; }
        .result { font-weight: bold; padding: 5px 10px; border-radius: 4px; }
        .result.pass { background: #4CAF50; color: white; }
        .result.fail { background: #f44336; color: white; }
        pre { background: #f9f9f9; padding: 10px; border-radius: 4px; overflow-x: auto; font-size: 12px; }
        .code { background: #f9f9f9; padding: 3px 6px; border-radius: 3px; font-family: monospace; }
    </style>
</head>
<body>
<h1>XSS Protection Unit Tests</h1>
<p>Testing htmlspecialchars() sanitization functions</p>
";
// Test Counter
$total_tests = 0;
$passed_tests = 0;
// Helper function to display test results
function test($name, $condition, $input, $output, $expected) {
    global $total_tests, $passed_tests;
    $total_tests++;
    $status = $condition ? "PASS" : "FAIL";
    $class = $condition ? "pass" : "fail";
    if ($condition) $passed_tests++;
    echo "<div class='test $class'>";
    echo "<h3>Test " . $total_tests . ": " . htmlspecialchars($name) . "</h3>";
    echo "<p><strong>Input:</strong> <code class='code'>" . htmlspecialchars($input) . "</code></p>";
    echo "<p><strong>Output:</strong> <code class='code'>" . htmlspecialchars($output) . "</code></p>";
    echo "<p><strong>Expected:</strong> <code class='code'>" . htmlspecialchars($expected) . "</code></p>";
    echo "<span class='result $class'>" . $status . "</span>";
    echo "</div>";
}
// TEST 1: Basic Script Tag with double quotes
$malicious_input = '<script>alert("XSS")</script>';
$sanitized = htmlspecialchars($malicious_input, ENT_QUOTES, 'UTF-8');
$expected = '&lt;script&gt;alert(&quot;XSS&quot;)&lt;/script&gt;';
test(
    "Sanitize Basic Script Tag",
    $sanitized === $expected,
    $malicious_input,
    $sanitized,
    $expected
);
// TEST 2: IMG Tag with onerror (double quotes)
$malicious_input = '<img src=x onerror="alert(1)">';
$sanitized = htmlspecialchars($malicious_input, ENT_QUOTES, 'UTF-8');
$expected = '&lt;img src=x onerror=&quot;alert(1)&quot;&gt;';
test(
    "Sanitize IMG Tag with onerror",
    $sanitized === $expected,
    $malicious_input,
    $sanitized,
    $expected
);
// TEST 3: SVG with onload (double quotes)
$malicious_input = '<svg onload="alert(1)">';
$sanitized = htmlspecialchars($malicious_input, ENT_QUOTES, 'UTF-8');
$expected = '&lt;svg onload=&quot;alert(1)&quot;&gt;';
test(
    "Sanitize SVG with onload",
    $sanitized === $expected,
    $malicious_input,
    $sanitized,
    $expected
);
// TEST 4: Double Quotes
$malicious_input = '"><script>alert("XSS")</script>';
$sanitized = htmlspecialchars($malicious_input, ENT_QUOTES, 'UTF-8');
$expected = '&quot;&gt;&lt;script&gt;alert(&quot;XSS&quot;)&lt;/script&gt;';
test(
    "Sanitize Double Quotes",
    $sanitized === $expected,
    $malicious_input,
    $sanitized,
    $expected
);
// TEST 5: Single Quotes
$malicious_input = "'><script>alert(1)</script>";
$sanitized = htmlspecialchars($malicious_input, ENT_QUOTES, 'UTF-8');
$expected = '&#039;&gt;&lt;script&gt;alert(1)&lt;/script&gt;';
test(
    "Sanitize Single Quotes",
    $sanitized === $expected,
    $malicious_input,
    $sanitized,
    $expected
);
// TEST 6: Normal Text is Preserved
$normal_input = "Hello World! This is normal text.";
$sanitized = htmlspecialchars($normal_input, ENT_QUOTES, 'UTF-8');
test(
    "Normal Text is Preserved",
    $sanitized === $normal_input,
    $normal_input,
    $sanitized,
    $normal_input
);
// TEST 7: Special Characters
$input_with_special = "Price: $50 & above";
$sanitized = htmlspecialchars($input_with_special, ENT_QUOTES, 'UTF-8');
$expected = "Price: $50 &amp; above";
test(
    "Ampersand is Properly Escaped",
    $sanitized === $expected,
    $input_with_special,
    $sanitized,
    $expected
);
// TEST 8: Mixed Content
$mixed_input = 'Pet name: <b>Fluffy</b> & owner: "John"';
$sanitized = htmlspecialchars($mixed_input, ENT_QUOTES, 'UTF-8');
$expected = 'Pet name: &lt;b&gt;Fluffy&lt;/b&gt; &amp; owner: &quot;John&quot;';

test(
    "Mixed Content with Tags and Special Chars",
    $sanitized === $expected,
    $mixed_input,
    $sanitized,
    $expected
);
// SUMMARY
echo "<div style='background: #333; color: white; padding: 20px; border-radius: 8px; margin-top: 30px;'>";
echo "<h2 style='margin: 0 0 10px 0;'>Test Summary</h2>";
echo "<p style='font-size: 18px; margin: 5px 0;'>Total Tests: <strong>" . $total_tests . "</strong></p>";
echo "<p style='font-size: 18px; margin: 5px 0;'>Passed: <strong style='color: #4CAF50;'>" . $passed_tests . "</strong></p>";
echo "<p style='font-size: 18px; margin: 5px 0;'>Failed: <strong style='color: #f44336;'>" . ($total_tests - $passed_tests) . "</strong></p>";
$percentage = ($passed_tests / $total_tests) * 100;
echo "<p style='font-size: 20px; margin: 15px 0 0 0;'>Success Rate: <strong>" . number_format($percentage, 1) . "%</strong></p>";
echo "</div>";
echo "</body></html>";
?>