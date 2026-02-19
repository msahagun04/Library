<?php
// Check if the form is submitted for borrowing a book
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['borrow'])) {
    // Establishing the database connection
    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "Librarysystems";

    $conn = new mysqli($servername, $username, $password, $database);

    // Check if the connection was successful
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Check if all form fields are set
    if (isset($_POST['title'], $_POST['username'], $_POST['email'], $_POST['borrow_date'], $_POST['return_due_date'])) {
        // Prepare and bind the INSERT statement
        $stmt = $conn->prepare("INSERT INTO transactions (title, username, email, borrow_date, return_due_date) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $title, $username, $email, $borrow_date, $return_due_date);

        // Set parameters and execute the statement
        $title = $_POST['title'];
        $username = $_POST['username'];
        $email = $_POST['email'];
        $borrow_date = $_POST['borrow_date'];
        $return_due_date = $_POST['return_due_date'];
        $stmt->execute();

        // Check if the transaction was successful
        if ($stmt->affected_rows > 0) {
            // Update the availability status of the borrowed book
            $update_stmt = $conn->prepare("UPDATE Books SET availability='Borrowed' WHERE title=?");
            $update_stmt->bind_param("s", $title);
            $update_stmt->execute();
            $update_stmt->close();

            // Redirect back to library.php
            header("Location: UserLibrary.php");
            exit();
        } else {
            echo "<p>Error borrowing book: " . $stmt->error . "</p>";
        }

        // Close the statement
        $stmt->close();
    } else {
        // If any form field is missing, display an error message
        echo "<p>Error: All form fields are required.</p>";
    }

    // Close the database connection
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Borrow Book</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f0f0f0;
        background-image: url("bglibrary1.jpg");
    }

    .container {
        max-width: 400px;
        margin: 50px auto;
        background-color: #fff;
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        background-color: rgba(249, 249, 249, 0.8);
    }

    h2 {
        text-align: center;
        margin-bottom: 20px;
    }

    label {
        display: block;
        margin-bottom: 5px;
    }

    input[type="text"], input[type="date"] {
        width: 100%;
        padding: 10px;
        margin-bottom: 10px;
        border: 1px solid #ccc;
        border-radius: 15px;
    }

    input[type="submit"] {
        background-color: #4CAF50;
        color: #fff;
        border: none;
        padding: 10px 20px;
        border-radius: 25px;
        cursor: pointer;
        width: 100%;
    }

    input[type="submit"]:hover {
        background-color: #45a049;
    }
</style>
</head>
<body>

<div class="container">
    <h2>Borrow Book</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <label for="title">Book Title:</label>
        <input type="text" name="title" required>
        
        <label for="username">Username:</label>
        <input type="text" name="username" required>
        
        <label for="email">Email:</label>
        <input type="text" name="email" required>

        <label for="borrow_date">Borrow Date:</label>
        <input type="date" name="borrow_date" required>

        <label for="return_due_date">Return Due Date:</label>
        <!-- Automatically set the return_due_date one week from the current date -->
        <input type="date" name="return_due_date" value="<?php echo date('Y-m-d', strtotime('+1 week')); ?>" required>

        <input type="submit" name="borrow" value="Borrow Book">
    </form>
</div>

</body>
</html>
