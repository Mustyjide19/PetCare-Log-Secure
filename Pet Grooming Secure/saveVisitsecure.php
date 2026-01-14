<?php

session_start([
    'cookie_httponly' => true,
    'cookie_secure' => false, 
    'cookie_samesite' => 'Strict'
]);


header("X-Frame-Options: DENY");
header("X-Content-Type-Options: nosniff");
header("X-XSS-Protection: 1; mode=block");
header("Referrer-Policy: strict-origin-when-cross-origin");

if (empty($_SESSION['username'])) {
    header("Location: loginsecure.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: landingsecure.php");
    exit;
}

if (
    empty($_POST['csrf_token']) ||
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
) {
    die("Invalid request.");
}

$petName   = trim($_POST['pet_name'] ?? '');
$visitDate = trim($_POST['visit_date'] ?? '');
$service   = trim($_POST['service'] ?? '');
$notes     = trim($_POST['notes'] ?? '');

if ($petName === '' || $visitDate === '' || $service === '') {
    die("Required fields missing.");
}

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "cs3sp";
$port       = 3308;

$conn = new mysqli($servername, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Database connection failed.");
}

$sql = "INSERT INTO grooming_visits (username, pet_name, visit_date, service, notes)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Query preparation failed.");
}

$stmt->bind_param(
    "sssss",
    $_SESSION['username'],
    $petName,
    $visitDate,
    $service,
    $notes
);

if (!$stmt->execute()) {
    die("Failed to save visit.");
}

$stmt->close();
$conn->close();

$_SESSION['success_message'] = "Grooming visit saved successfully.";

header("Location: showVisitssecure.php");
exit;