<?php
session_start();
if(!isset($_SESSION['loggedin'])|| $_SESSION['loggedin'] !== true) {
    header("Location: UserLogin.php");
    exit;
}

// Database connection details
$servername = "localhost";
$db_username = "root"; // Changed variable name to avoid conflict
$password = "";
$database = "librarysystems";

// Establishing the database connection
$conn = new mysqli($servername, $db_username, $password, $database); // Used $db_username here

// Check if the connection was successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle search query
if(isset($_GET['submit']) && !empty($_GET['search'])) {
    $search = $_GET['search'];
    $sql = "SELECT * FROM Books WHERE title LIKE '%$search%'";
} else {
    // Query to fetch all books
    $sql = "SELECT * FROM Books";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mini Library</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-image: url("bglibrary1.jpg");
        margin: 0;
        padding: 20px;
    }

    .container {
        max-width: 900px;
        margin: 0 auto;
        background-color: #fff;
        padding: 20px;
        border-radius: 5px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        background-color: rgba(249, 249, 249, 0.8);
    }
    .Header{
        background-color:Green;
        padding: 15px;
        color:white;
        margin-bottom:15px;
        border-radius:5px;
        margin-top:5px;
        border-radius:50px;
    }

    h1 {
        text-align: center;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    th, td {
        padding: 8px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    tr:hover {
        background-color: #f2f2f2;
    }

    th {
        background-color: #4CAF50;
        color: white;
    }

    .search-form {
        margin-bottom: 20px;
    }

    .search-input {
        width: 100%;
        padding: 10px;
        margin-bottom: 10px;
        border: 1px solid #ccc;
        border-radius: 20px;
    }

    .search-btn, .refresh-btn, .borrow-btn, .return-btn, .logout-btn {
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        margin-right: 10px;
    }

    .search-btn, .refresh-btn {
        background-color: #4CAF50;
        color: #fff;
    }

    .borrow-btn, .return-btn {
        background-color: #008CBA;
        color: #fff;
    }

    .logout-btn {
        background-color: #f44336; /* Red color for logout button */
        color: #fff;
    }
</style>
</head>
<body>

<div class="container">
    <div class="Header">
        <h1>Embark on Knowledge Journeys,Discover Your Potential</h1>
    </div>

    <form class="search-form" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="get">
        <input class="search-input" type="text" name="search" placeholder="Search by title">
        <button class="search-btn" type="submit" name="submit">Search</button>
        <button class="refresh-btn" type="button" onclick="window.location.href = 'UserLibrary.php';">Refresh</button>
    </form>

    <?php
    if ($result->num_rows > 0) {
        echo "<table>";
        echo "<tr><th>book_id</th><th>Title</th><th>Author</th><th>ISBN</th><th>Published Year</th><th>Genre</th><th>Availability</th><th>Action</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row["book_id"] . "</td>";
            echo "<td>" . $row["title"] . "</td>";
            echo "<td>" . $row["author"] . "</td>";
            echo "<td>" . $row["isbn"] . "</td>";
            echo "<td>" . $row["published_year"] . "</td>";
            echo "<td>" . $row["genre"] . "</td>";
            echo "<td>" . $row["availability"] . "</td>";
            echo "<td>";
            if($row["availability"] == "Available") {
                echo "<form action='borrowed.php' method='post'>";
                echo "<button class='borrow-btn' type='submit' name='borrow' value='" . $row["title"] . "'>Borrow</button>";
            } elseif ($row["availability"] == "Borrowed") {
                echo "<form action='return.php' method='post'>";
                echo "<button class='return-btn' type='submit' name='return' value='" . $row["title"] . "'>Return</button>";
            }
            echo "</form>";
            echo "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No books found</p>";
    }
    ?>

<form action="UserLogout.php" method="post">
    <button class="logout-btn" type="submit" name="logout">Logout</button>
</form>
</div>

</body>
</html>
