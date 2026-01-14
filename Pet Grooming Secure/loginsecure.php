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

if (isset($_SESSION['username']) && $_SESSION['username'] !== '') {
    header("Location: landingsecure.php");
    exit;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        empty($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        $error = "Invalid request.";
    } else {

        $usernameInput = trim($_POST['username'] ?? '');
        $passwordInput = trim($_POST['password'] ?? '');

        if ($usernameInput === '' || $passwordInput === '') {
            $error = "All fields are required.";
        } else {

            $conn = new mysqli("localhost", "root", "", "cs3sp", 3308);

            if ($conn->connect_error) {
                $error = "Database connection failed.";
            } else {

                $stmt = $conn->prepare(
                    "SELECT username, password FROM users WHERE username = ?"
                );

                if ($stmt === false) {
                    $error = "Login failed.";
                } else {

                    $stmt->bind_param("s", $usernameInput);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    if ($result && $result->num_rows === 1) {
                        $user = $result->fetch_assoc();

                        if ($passwordInput === $user['password']) {
                            session_regenerate_id(true);
                            $_SESSION['username'] = $user['username'];
                            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                            header("Location: landingsecure.php");
                            exit;
                        } else {
                            $error = "Invalid username or password.";
                        }
                    } else {
                        $error = "Invalid username or password.";
                    }

                    $stmt->close();
                }

                $conn->close();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Pet Grooming Login - Secure</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
body {
    background: #f2f5ff;
    font-family: Arial, sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
.card {
    background: #fff;
    width: 350px;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,.15);
    text-align: center;
}
input {
    width: 100%;
    padding: 12px;
    margin-bottom: 15px;
}
input[type=submit] {
    background: #4c6ef5;
    color: white;
    border: none;
    cursor: pointer;
}
.error {
    color: red;
    font-weight: bold;
}
</style>
</head>
<body>

<div class="card">
<h2>Pet Grooming Login (Secure)</h2>

<?php if ($error !== ''): ?>
<p class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>

<form method="post" action="loginsecure.php">
<input type="hidden" name="csrf_token"
       value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<input type="submit" value="Login">
</form>
</div>

</body>
</html>
