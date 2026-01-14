<!DOCTYPE html>
<html>
<head>
<title>Your Grooming Visits</title>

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
        color: red;
        font-weight: bold;
        margin-bottom: 20px;
    }

    .debug {
        text-align: center;
        font-size: 13px;
        color: #555;
        margin-bottom: 5px;
    }
</style>
</head>
<body>

<div class="container">

<?php
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "cs3sp";
$port       = 3308;   // THE FIX

session_start();
$userSession = $_SESSION['username'];


$conn = new mysqli($servername, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    die("<div class='msg'>Connection failed: " . $conn->connect_error . "</div>");
}


if (empty($_GET['user'])) {
    echo "<div class='debug'>Empty username in GET → using session user.</div>";
    $userRequested = $userSession;
} else {
    echo "<div class='debug'>Username taken from GET.</div>";
    $userRequested = $_GET['user'];
}

if ($userRequested == $userSession) {

    echo "<h2>Your Grooming Visits</h2>";

    $sql = "SELECT * FROM grooming_visits WHERE username='" . $userRequested . "'";
    $result = mysqli_query($conn, $sql);

   
    if (!$result) {
        echo "<div class='msg'>Query failed: " . $conn->error . "</div>";
        exit;
    }

  
    if ($result->num_rows > 0) {

        while ($row = $result->fetch_assoc()) {
            echo "
            <div class='visit-card'>
                <strong>Pet:</strong> " . $row['pet_name'] . "<br>
                <strong>Date:</strong> " . $row['visit_date'] . "<br>
                <strong>Service:</strong> " . $row['service'] . "<br>
                <strong>Notes:</strong> " . $row['notes'] . "
            </div>";
        }

    } else {
        echo "<div class='msg'>No visits found.</div>";
    }

} else {
    echo "<div class='msg'>Unauthorised access.</div>";
}

$conn->close();
?>

</div>

</body>
</html>
