<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "librarysystems";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$username = "";
$password = "";
$alert_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM admin WHERE username = '$username'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row["password"])) {
            $_SESSION["admin_username"] = $username;
            header("Location: Adminlibrary.php");
            exit();
        } else {
            $alert_message = "Your username or password are incorrect";
        }
    } else {
        $alert_message = "The Account was not found";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f0f5f9;
        margin: 0;
        padding: 0;
    }
    .container {
        max-width: 400px;
        margin: 100px auto;
        padding: 70px;
        border-radius: 30px;
        background-color: #ffffff;
        box-shadow: 0px 0px 10px 0px rgba(0,0,0,0.1);
        
    }
    h2 {
        text-align: center;
        color: black;
    }
    .form-group {
        margin-bottom: 20px;
    }
    label {
        display: block;
        font-weight: bold;
        color: #333;
    }
    input[type="text"],
    input[type="password"] {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 25px;
        box-sizing: border-box;
    }
    .btn {
        width: 100%;
        padding: 10px;
        background-color: #4caf50;
        color: #fff;
        border: none;
        border-radius: 25px;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        text-align: center;
        margin-bottom:15px;
        transition: background-color 0.3s, box-shadow 0.3s;
    }
    .btn:hover {
        background-color: #7bae7c;
        box-shadow: 0px 0px 10px 0px rgba(0,0,0,0.3);
    }
    .register-container {
        text-align: center;
        margin-top: 20px;
    }
    .register-link {
        color: #4caf50;
        text-decoration: none;
        padding: 10px 20px;
        background-color: #fff;
        border: 1px solid #4caf50;
        border-radius: 5px;
        transition: background-color 0.3s, color 0.3s;
    }
    .register-link:hover {
        background-color: #4caf50;
        color: #fff;
    }
</style>
</head>
<body>
<div class="container">
<a href="index.php" style="position: absolute; top: 10px; left: 10px;"><i class="fas fa-home"></i></a>

    <h2>Admin Login</h2>
    <?php if (!empty($alert_message)) { ?>
        <div class="alert"><?php echo $alert_message; ?></div>
    <?php } ?>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <div class="form-group">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" value="<?php echo $username; ?>">
        </div>
        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" id="password" name="password">
        </div>
        <button type="submit" class="btn">Login</button>
        <div class="register-container">
            <a href="adminregister.php" class="register-link">Register</a>
        </div>
    </form>
</div>
</body>
</html>
