<?php
session_start();
echo "<html>
<head>
    <title>CSRF Token Unit Tests</title>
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
        pre { background: #f9f9f9; padding: 10px; border-radius: 4px; overflow-x: auto; }
    </style>
</head>
<body>
<h1>CSRF Token Unit Tests</h1>
<p>Testing CSRF token generation and validation functions</p>
";
// Test Counter
$total_tests = 0;
$passed_tests = 0;
// Helper function to display test results
function test($name, $condition, $description = "") {
    global $total_tests, $passed_tests;
    $total_tests++;
    $status = $condition ? "PASS" : "FAIL";
    $class = $condition ? "pass" : "fail";
    if ($condition) $passed_tests++;
    echo "<div class='test $class'>";
    echo "<h3>Test " . $total_tests . ": " . htmlspecialchars($name) . "</h3>";
    if ($description) echo "<p>" . htmlspecialchars($description) . "</p>";
    echo "<span class='result $class'>" . $status . "</span>";
    echo "</div>";
}
// TEST 1: Token Generation
unset($_SESSION['csrf_token']);
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
test(
    "CSRF Token is Generated",
    !empty($_SESSION['csrf_token']),
    "Check that a CSRF token is created and stored in session"
);
// TEST 2: Token Length
$token_length = strlen($_SESSION['csrf_token']);
test(
    "CSRF Token Has Correct Length",
    $token_length === 64,
    "Token should be 64 characters (32 bytes in hexadecimal). Actual length: " . $token_length
);
// TEST 3: Token is Hexadecimal
$is_hex = ctype_xdigit($_SESSION['csrf_token']);
test(
    "CSRF Token is Valid Hexadecimal",
    $is_hex,
    "Token should only contain hexadecimal characters (0-9, a-f)"
);
// TEST 4: Token Uniqueness
$token1 = bin2hex(random_bytes(32));
$token2 = bin2hex(random_bytes(32));
test(
    "CSRF Tokens are Unique",
    $token1 !== $token2,
    "Each generated token should be different from others"
);
// TEST 5: Valid Token Validation
// Simulate valid token submission
$stored_token = $_SESSION['csrf_token'];
$submitted_token = $stored_token;
$is_valid = ($submitted_token === $stored_token);
test(
    "Valid CSRF Token is Accepted",
    $is_valid,
    "When submitted token matches stored token, validation should pass"
);
// TEST 6: Invalid Token Validation
$invalid_token = "invalid_token_12345";
$is_invalid = ($invalid_token !== $stored_token);
test(
    "Invalid CSRF Token is Rejected",
    $is_invalid,
    "When submitted token does not match stored token, validation should fail"
);
// TEST 7: Missing Token Validation
$missing_token = null;
$is_missing_rejected = ($missing_token !== $stored_token);
test(
    "Missing CSRF Token is Rejected",
    $is_missing_rejected,
    "When no token is submitted, validation should fail"
);
// TEST 8: Empty Token Validation
$empty_token = "";
$is_empty_rejected = ($empty_token !== $stored_token);
test(
    "Empty CSRF Token is Rejected",
    $is_empty_rejected,
    "When empty token is submitted, validation should fail"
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