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

$userSession = $_SESSION['username'];

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];

$conn = new mysqli("localhost", "root", "", "cs3sp", 3308);
if ($conn->connect_error) {
    die("Database connection failed.");
}

$infoUrl = $_GET['infoUrl'] ?? '';
$ssrfMessage = "";
$ssrfSnippet = "";

if (!empty($infoUrl)) {
    $infoUrl = trim($infoUrl);
    $parsed = parse_url($infoUrl);

    if (
        !isset($parsed['scheme'], $parsed['host']) ||
        !in_array($parsed['scheme'], ['http', 'https'], true)
    ) {
        $ssrfMessage = "Invalid URL.";
    } else {
        $host = $parsed['host'];

        if (
            $host === 'localhost' ||
            preg_match('/^(127\.|10\.|192\.168\.|172\.(1[6-9]|2[0-9]|3[0-1]))/', $host)
        ) {
            $ssrfMessage = "Access to internal resources is blocked.";
        } else {
            $context = stream_context_create([
                'http' => [
                    'timeout' => 3
                ]
            ]);
            $content = @file_get_contents($infoUrl, false, $context);

            if ($content !== false) {
                $ssrfSnippet = htmlspecialchars(substr($content, 0, 300), ENT_QUOTES, 'UTF-8');
            } else {
                $ssrfMessage = "Unable to retrieve content.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PetCare Log - Dashboard (Secure)</title>

<style>
body {
    background: #f6f8ff;
    font-family: Arial, sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}
.card {
    background: white;
    width: 500px;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    text-align: center;
}
h2, h3 { color: #3949ab; }
input[type="text"], input[type="date"], textarea {
    width: 100%;
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #ccc;
    margin-bottom: 15px;
}
input[type="submit"] {
    width: 100%;
    padding: 12px;
    background: #5c6bc0;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
}
input[type="submit"]:hover {
    background: #3f4ea3;
}
a {
    text-decoration: none;
    color: #3949ab;
}
.error {
    color: red;
    font-weight: bold;
}
</style>
</head>
<body>

<div class="card">

<h2>Welcome, <?= htmlspecialchars($userSession, ENT_QUOTES, 'UTF-8') ?>!</h2>
<p>You are logged in to the pet grooming system.</p>

<hr>

<h3>Add a New Grooming Visit</h3>

<form action="saveVisitsecure.php" method="POST">
    <input type="text" name="pet_name" placeholder="Pet Name" required>
    <input type="date" name="visit_date" required>
    <input type="text" name="service" placeholder="Service" required>
    <textarea name="notes" rows="3" placeholder="Notes (optional)"></textarea>

    <input type="hidden" name="csrf_token"
           value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

    <input type="submit" value="Save Visit">
</form>

<p><a href="showVisitssecure.php">View All Grooming Visits</a></p>

<hr>

<h3>External Information Lookup</h3>

<form method="get">
    <input type="text" name="infoUrl" placeholder="https://example.com">
    <input type="submit" value="Fetch Info">
</form>

<?php if ($ssrfMessage !== ''): ?>
<p class="error"><?= htmlspecialchars($ssrfMessage, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>

<?php if ($ssrfSnippet !== ''): ?>
<p><?= $ssrfSnippet ?></p>
<?php endif; ?>

<hr>

<p><a href="logoutsecure.php">Logout</a></p>

</div>

</body>
</html>
