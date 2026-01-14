<?php
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "cs3sp";
$port       = 3308;


$conn = new mysqli($servername, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    die("DB connection failed: " . $conn->connect_error);
}

$user     = $_GET['username']   ?? "";
$pet      = $_GET['pet_name']   ?? "";
$date     = $_GET['visit_date'] ?? "";
$service  = $_GET['service']    ?? "";
$notes    = $_GET['notes']      ?? "";


$sql = "INSERT INTO grooming_visits (username, pet_name, visit_date, service, notes)
        VALUES ('$user', '$pet', '$date', '$service', '$notes')";

?>
<!DOCTYPE html>
<html>
<head>
<title>Visit Saved</title>
<style>
    body {
        background: #f6f8ff;
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }
    .card {
        background: white;
        width: 500px;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        text-align: center;
    }
    h2 { color: #3949ab; }
    .success { 
        color: #2e7d32; 
        font-weight: bold;
        margin: 20px 0;
    }
    .detail {
        background: #f0f4ff;
        padding: 15px;
        border-radius: 8px;
        margin: 15px 0;
        text-align: left;
    }
    .detail strong {
        color: #3949ab;
    }
    a {
        display: inline-block;
        margin-top: 20px;
        padding: 10px 20px;
        background: #5c6bc0;
        color: white;
        text-decoration: none;
        border-radius: 8px;
    }
    a:hover { background: #3f4ea3; }
</style>
</head>
<body>

<div class="card">

<?php
if ($conn->query($sql) === TRUE) {
    echo "<h2>✅ Visit Saved Successfully!</h2>";
    
    
    echo "<div class='detail'>";
    echo "<strong>Pet Name:</strong> " . $pet . "<br><br>";
    echo "<strong>Visit Date:</strong> " . $date . "<br><br>";
    echo "<strong>Service:</strong> " . $service . "<br><br>";
    echo "<strong>Notes:</strong> " . $notes;
    echo "</div>";
    
    echo "<a href='landing.php?username=" . $user . "&password=dummy'>Add Another Visit</a><br>";
    echo "<a href='showVisits.php?user=" . $user . "'>View All Visits</a>";
    
} else {
    echo "<p style='color:red;'>Error: " . $conn->error . "</p>";
}

$conn->close();
?>

</div>

</body>
</html>