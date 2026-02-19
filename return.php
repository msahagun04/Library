<?php
// Check if the form is submitted for returning a book
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['return'])) {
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
    if (isset($_POST['title'], $_POST['username'], $_POST['return_date'])) {
        // Prepare and bind the UPDATE statement
        $stmt = $conn->prepare("UPDATE transactions SET return_date=? WHERE title=? AND username=?");
        if (!$stmt) {
            echo "Error preparing statement: " . $conn->error;
        }
        $stmt->bind_param("sss", $return_date, $title, $username);

        // Set parameters and execute the statement
        $title = $_POST['title'];
        $username = $_POST['username'];
        $return_date = $_POST['return_date'];
        $stmt->execute();

        // Check if the transaction was successful
        if ($stmt->affected_rows > 0) {
            // Update the availability status of the returned book in the Books table
            $update_stmt = $conn->prepare("UPDATE Books SET availability='Available' WHERE title=?");
            $update_stmt->bind_param("s", $title);
            $update_stmt->execute();
            $update_stmt->close();

            // Redirect to UserLibrary.php
            header("Location: UserLibrary.php");
            exit(); // Make sure to exit after redirecting
        } else {
            echo "Error returning book: " . $stmt->error;
        }

        // Close the statement and the database connection
        $stmt->close();
        $conn->close();
    } else {
        echo "Error: All form fields are required.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Return Book</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f0f0f0;
        background-image: url("bglibrary3.jpg");
        
}

    .container {
        max-width: 400px;
        margin: 50px auto;
        background-color: #fff;
        padding: 50px;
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
    <h2>Return Book</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <label for="title">Book Title:</label>
        <input type="text" name="title" required>
        
        <label for="username">Username:</label>
        <input type="text" name="username" required>
        
        <label for="return_date">Return Date:</label>
        <input type="date" name="return_date" required>

        <input type="submit" name="return" value="Return Book">
    </form>
</div>

</body>
</html>
