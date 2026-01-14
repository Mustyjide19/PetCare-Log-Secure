<?php
echo "<html>
<head>
    <title>Form Validation Unit Tests</title>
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
    </style>
</head>
<body>
<h1>Form Validation Unit Tests</h1>
<p>Testing input validation functions</p>
";
$total_tests = 0;
$passed_tests = 0;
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
function validatePetName($name) {
    return !empty(trim($name)) && strlen($name) <= 100;
}
function validateDate($date) {
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d && $d->format('Y-m-d') === $date;
}
function validateService($service) {
    return !empty(trim($service)) && strlen($service) <= 200;
}
function validateNonEmpty($value) {
    return !empty(trim($value));
}
// TEST 1: Valid Pet Name
$valid_name = "Fluffy";
test(
    "Valid Pet Name is Accepted",
    validatePetName($valid_name),
    "Pet name 'Fluffy' should be valid"
);
// TEST 2: Empty Pet Name
$empty_name = "";
test(
    "Empty Pet Name is Rejected",
    !validatePetName($empty_name),
    "Empty pet name should be rejected"
);
// TEST 3: Whitespace-only Pet Name
$whitespace_name = "   ";
test(
    "Whitespace-only Pet Name is Rejected",
    !validatePetName($whitespace_name),
    "Pet name with only spaces should be rejected"
);
// TEST 4: Too Long Pet Name
$long_name = str_repeat("A", 101);
test(
    "Overly Long Pet Name is Rejected",
    !validatePetName($long_name),
    "Pet name longer than 100 characters should be rejected"
);
// TEST 5: Valid Date Format
$valid_date = "2024-12-10";
test(
    "Valid Date Format (YYYY-MM-DD) is Accepted",
    validateDate($valid_date),
    "Date '2024-12-10' should be valid"
);
// TEST 6: Invalid Date Format
$invalid_date = "12/10/2024";
test(
    "Invalid Date Format is Rejected",
    !validateDate($invalid_date),
    "Date '12/10/2024' should be rejected (wrong format)"
);
// TEST 7: Invalid Date (Impossible Date)
$impossible_date = "2024-13-45";
test(
    "Impossible Date is Rejected",
    !validateDate($impossible_date),
    "Date '2024-13-45' should be rejected (month 13, day 45 don't exist)"
);
// TEST 8: Empty Date
$empty_date = "";
test(
    "Empty Date is Rejected",
    !validateDate($empty_date),
    "Empty date should be rejected"
);
// TEST 9: Valid Service
$valid_service = "Grooming";
test(
    "Valid Service Name is Accepted",
    validateService($valid_service),
    "Service 'Grooming' should be valid"
);
// TEST 10: Empty Service
$empty_service = "";
test(
    "Empty Service is Rejected",
    !validateService($empty_service),
    "Empty service should be rejected"
);
// TEST 11: Non-Empty Validation - Valid
$non_empty = "Some text";
test(
    "Non-Empty String Passes Validation",
    validateNonEmpty($non_empty),
    "String with content should pass non-empty check"
);
// TEST 12: Non-Empty Validation - Empty
$empty = "";
test(
    "Empty String Fails Non-Empty Validation",
    !validateNonEmpty($empty),
    "Empty string should fail non-empty check"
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