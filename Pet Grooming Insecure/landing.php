<?php
session_start();


$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "cs3sp";
$port       = 3308;

$conn = new mysqli($servername, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    die("❌ Database connection failed: " . $conn->connect_error);
}

$user = $_GET['username'] ?? "";
$pass = $_GET['password'] ?? "";

$sql = "SELECT * FROM users WHERE username='" . $user . "' AND password='" . $pass . "'";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
<title>PetCare Log - Dashboard</title>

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
        width: 450px;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        text-align: center;
    }
    h2, h3 { color: #3949ab; }
    input[type="text"], textarea {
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
    input[type="submit"]:hover { background: #3f4ea3; }
</style>

</head>
<body>

<div class="card">
<?php
if ($result && mysqli_num_rows($result) > 0) {

    echo "<h2>Welcome, " . $user . " 👋</h2>";

    
    $_SESSION['username'] = $user;

    echo "<h3>Add a New Grooming Visit</h3>";

    echo "<form action='saveVisit.php' method='get'>
            <input type='text' name='pet_name' placeholder='Pet Name' required>
            <input type='text' name='visit_date' placeholder='YYYY-MM-DD' required>
            <input type='text' name='service' placeholder='Service' required>
            <textarea name='notes' rows='3' placeholder='Notes (optional)'></textarea>

            <!-- Keep username for insecure association -->
            <input type='hidden' name='username' value='" . $user . "'>

            <input type='submit' value='Save Visit'>
          </form>";

    echo "<br><a href='showVisits.php?user=" . $user . "'>📄 View All Grooming Visits</a>";

} else {
    echo "<p style='color:red;font-weight:bold;'>Incorrect login.</p>";
}
?>
</div>

</body>
</html>
