<?php
session_start();

// I-check kung may POST data mula sa form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Koneksyon sa database
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "librarysystems";

    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // I-check kung ang mga key "email" at "password" ay naka-set sa $_POST array bago gamitin
    if(isset($_POST['email']) && isset($_POST['password'])) {
        // Kunin ang email at password mula sa form
        $email = $_POST['email'];
        $password = $_POST['password'];

        // Query para hanapin ang record sa Users table na may parehong email at password
        $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
        $result = $conn->query($sql);

        // I-check kung may nakitang resulta
        if ($result->num_rows > 0) {
            // I-set ang session variable na naka-log in na
            $_SESSION['loggedin'] = true;
            // Redirect sa UserLibrary.php
            header("Location: UserLibrary.php");
            exit();
        } else {
            // I-check kung may record na nahanap sa table na may parehong email
            $sql_check_email = "SELECT * FROM users WHERE email='$email'";
            $result_check_email = $conn->query($sql_check_email);
            if ($result_check_email->num_rows > 0) {
                echo '<script>alert("Incorrect password");</script>';
            } else {
                echo '<script>alert("Account not found");</script>';
            }
        }
    } else {
        echo '<script>alert("Email or password not provided");</script>';
    }

    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>User Login</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
<style>
     body {
        font-family: Arial, sans-serif;
        background-color: #f0f5f9; /* Light blue background */
        margin: 0;
        padding: 0;
    }
    .container {
        max-width: 400px;
        margin: 100px auto; /* Center the container vertically and horizontally */
        padding: 70px;
        border-radius: 30px;
        background-color: #ffffff; /* White container background */
        box-shadow: 0px 0px 10px 0px rgba(0,0,0,0.1); /* Box shadow for container */
        
    }
    h2 {
        text-align: center;
        color: black; /* Updated to black */
    }
    .form-group {
        margin-bottom: 20px;
    }
    label {
        display: block;
        font-weight: bold;
        color: #333; /* Dark text color */
    }
    input[type="email"],
    input[type="password"] {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 25px;
        box-sizing: border-box; /* Include padding in width calculation */
    }
    .btn {
        width: 100%;
        padding: 10px;
        background-color: #4caf50; /* Green button color */
        color: #fff; /* White text color */
        border: none;
        border-radius: 25px;
        cursor: pointer;
        transition: background-color 0.3s; /* Smooth transition for hover effect */
        text-decoration: none; /* Remove underline */
        display: inline-block;
        text-align: center;
        margin-bottom:15px;
    }
    .btn:hover {
        background-color: #45a049; /* Darker green color on hover */
    }
    .register-container {
        text-align: center; /* Center align the register link */
        margin-top: 20px; /* Add margin for spacing */
    }
    .register-link {
        color: #007bff; /* Blue color for register link */
        text-decoration: none;
        padding: 10px 20px; /* Padding for button-like appearance */
        border: 1px solid #007bff; /* Add border */
        border-radius: 5px; /* Add border radius */
        transition: background-color 0.3s, color 0.3s; /* Smooth transition for hover effect */
    }
    .register-link:hover {
        background-color: #007bff; /* Darker blue color on hover */
        color: #fff; /* White text color on hover */
    }
</style>
</head>
<body>
    
<div class="container">
<a href="index.php" style="position: absolute; top: 10px; left: 10px;"><i class="fas fa-home"></i></a>
    <h2>User Login</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group">
            <button type="submit" class="btn">Login</button>
            <a href="UserRegister.php">Not Have an Account?</a>
        </div>
    </form>
</div>
</body>
</html>
