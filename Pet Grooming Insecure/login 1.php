<!DOCTYPE html>
<html>
<head>
<title>Pet Grooming Login</title>

<style>
    body {
        background: #f2f5ff;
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
        width: 350px;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        text-align: center;
    }

    h2 {
        color: #3b4cc0;
        margin-bottom: 25px;
    }

    input[type="text"],
    input[type="password"] {
        width: 100%;
        padding: 12px;
        margin-bottom: 18px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 15px;
    }

    input[type="submit"] {
        width: 100%;
        padding: 12px;
        background: #4c6ef5;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
        transition: 0.2s;
    }

    input[type="submit"]:hover {
        background: #3b5bdb;
    }
</style>

</head>
<body>

<div class="card">

    <h2>Pet Grooming Login</h2>

    <form action="landing.php" method="get">
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <input type="submit" value="Login">
    </form>

</div>

</body>
</html>
