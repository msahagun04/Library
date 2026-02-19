<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "librarysystems";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $age = $_POST['age'];
    $address = $_POST['address'];
    $contact = $_POST['contact'];

    $sql = "INSERT INTO users (fullname, username, email, password, age, address, contact)
    VALUES ('$fullname', '$username', '$email', '$password', '$age', '$address', '$contact')";

    if ($conn->query($sql) === TRUE) {
        header("Location: UserLogin.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Registration</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f0f5f9;
        margin: 0;
        padding: 0;
        ba
    }
    .container {
        max-width: 400px;
        margin: 50px auto;
        padding: 50px;
        border-radius: 30px;
        background-color: #fff;
        box-shadow: 0px 0px 10px 0px rgba(0,0,0,0.1);
    }
    h2 {
        text-align: center;
        color: green;
    }
    .form-group {
        margin-bottom: 20px;
    }
    label {
        display: block;
        font-weight: bold;
        color: #000;
    }
    input[type="text"],
    input[type="email"],
    input[type="password"],
    input[type="number"] {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 25px;
        box-sizing: border-box;
    }
    input[type="text"]:focus,
    input[type="email"]:focus,
    input[type="password"]:focus,
    input[type="number"]:focus {
        outline: none;
        border-color: #007bff;
    }
    .btn {
        width: 100%;
        padding: 10px;
        background-color: #4caf50;
        color: #fff;
        border: none;
        border-radius: 25px;
        cursor: pointer;
        transition: background-color 0.3s;
        margin-bottom: 20px;
    }
    .btn:hover {
        background-color: #45a049;
    }
    .login-link {
        display: block;
        text-align: center;
        color: #007bff;
        text-decoration: none;
        margin-top: 10px;
    }
    .login-link:hover {
        text-decoration: underline;
    }
</style>
</head>
<body>
<div class="container">
<a href="index.php" style="position: absolute; top: 10px; left: 10px;"><i class="fas fa-home"></i></a>
    <h2>User Registration</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
        <div class="form-group">
            <label for="fullname">Full Name:</label>
            <input type="text" id="fullname" name="fullname" required>
        </div>
        <div class="form-group">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
        </div>
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group">
            <label for="age">Age:</label>
            <input type="number" id="age" name="age" required>
        </div>
        <div class="form-group">
            <label for="address">Address:</label>
            <input type="text" id="address" name="address" required>
        </div>
        <div class="form-group">
            <label for="contact">Contact No.:</label>
            <input type="text" id="contact" name="contact" pattern="[0-9]{10}" title="Please enter a 10-digit phone number" required>
        </div>
        <div class="form-group">
            <button type="submit" class="btn">Register</button>
            <a href="UserLogin.php">Already have an account?</a>
        </div>
    </form>
</div>
</body>
</html>
