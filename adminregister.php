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
$email = "";
$password = "";
$alert_message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    if (empty($username) || empty($email) || empty($password)) {
        $alert_message = "Please fill in all fields.";
    } else {
        $sql_check_email = "SELECT * FROM admin WHERE email = '$email'";
        $result_check_email = $conn->query($sql_check_email);
        if ($result_check_email->num_rows > 0) {
            $alert_message = "This email is already used!";
        } else {
            $sql_check_username = "SELECT * FROM admin WHERE username = '$username'";
            $result_check_username = $conn->query($sql_check_username);
            if ($result_check_username->num_rows > 0) {
                $alert_message = "This username already exists!";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $sql_insert_admin = "INSERT INTO admin (username, email, password) VALUES ('$username', '$email', '$hashed_password')";
                if ($conn->query($sql_insert_admin) === TRUE) {
                    $alert_message = "Your Admin Account is created Successfully!";
                    header("Location: Adminlogin.php");
                    exit();
                } else {
                    $alert_message = "Error: " . $sql_insert_admin . "<br>" . $conn->error;
                }
            }
        }
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Registration</title>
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
    input[type="password"],
    input[type="email"] {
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
    .home-icon {
        position: absolute;
        top: 10px;
        left: 10px;
        text-decoration: none;
        color: #333;
    }
    .home-icon i {
        font-size: 20px;
    }
</style>
</head>
<body>
<div class="container">
    <a href="index.php" class="home-icon"><i class="fas fa-home"></i></a>
    <h2>Admin Registration</h2>
    <?php if (!empty($alert_message)) { ?>
        <div class="alert"><?php echo $alert_message; ?></div>
    <?php } ?>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <div class="form-group">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" value="<?php echo $username; ?>">
        </div>
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo $email; ?>">
        </div>
        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" id="password" name="password">
        </div>
        <button type="submit" class="btn">Register</button>
        <a href="adminlogin.php">Already have an account?</a>
    </form>
</div>
</body>
</html>
