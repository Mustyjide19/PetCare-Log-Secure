<?php


session_start([
    'cookie_httponly' => true,
    'cookie_secure' => false, 
    'cookie_samesite' => 'Strict'
]);


header("X-Frame-Options: DENY");
header("X-Content-Type-Options: nosniff");
header("X-XSS-Protection: 1; mode=block");
header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline'");
header("Referrer-Policy: strict-origin-when-cross-origin");

if (empty($_SESSION['username'])) {
    header("Location: loginsecure.php");
    exit;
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

$userSession = $_SESSION['username'];

$sql = "SELECT pet_name, visit_date, service, notes 
        FROM grooming_visits 
        WHERE username = ?
        ORDER BY visit_date DESC";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Query preparation failed.");
}

$stmt->bind_param("s", $userSession);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Your Grooming Visits (Secure)</title>

<style>
body {
    background: #eef2ff;
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    min-height: 100vh;
}
.container {
    margin-top: 50px;
    background: white;
    width: 600px;
    padding: 35px;
    border-radius: 14px;
    box-shadow: 0 4px 14px rgba(0,0,0,0.18);
}
h2 {
    color: #3b4cc0;
    text-align: center;
    margin-bottom: 30px;
}
.visit-card {
    background: #f6f7ff;
    padding: 18px;
    border-radius: 10px;
    margin-bottom: 20px;
    border-left: 5px solid #4c6ef5;
}
.visit-card strong {
    color: #2a3a8c;
}
.msg {
    text-align: center;
    font-weight: bold;
    margin-bottom: 20px;
}
.success {
    color: green;
}
.empty {
    color: red;
}
a {
    text-decoration: none;
    color: #3b4cc0;
    display: block;
    text-align: center;
    margin-top: 25px;
}
</style>

</head>
<body>

<div class="container">

<h2>Your Grooming Visits</h2>

<?php if (!empty($_SESSION['success_message'])): ?>
    <div class="msg success">
        <?php
        echo htmlspecialchars($_SESSION['success_message'], ENT_QUOTES, 'UTF-8');
        unset($_SESSION['success_message']);
        ?>
    </div>
<?php endif; ?>

<?php if ($result->num_rows > 0): ?>

    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="visit-card">
            <strong>Pet:</strong>
            <?php echo htmlspecialchars($row['pet_name'], ENT_QUOTES, 'UTF-8'); ?><br>

            <strong>Date:</strong>
            <?php echo htmlspecialchars($row['visit_date'], ENT_QUOTES, 'UTF-8'); ?><br>

            <strong>Service:</strong>
            <?php echo htmlspecialchars($row['service'], ENT_QUOTES, 'UTF-8'); ?><br>

            <strong>Notes:</strong>
            <?php echo htmlspecialchars($row['notes'], ENT_QUOTES, 'UTF-8'); ?>
        </div>
    <?php endwhile; ?>

<?php else: ?>
    <div class="msg empty">No visits found.</div>
<?php endif; ?>

<a href="landingsecure.php">Back to Dashboard</a>

</div>

</body>
</html>
<?php
$stmt->close();
$conn->close();
?>