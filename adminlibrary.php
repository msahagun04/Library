<?php
session_start();
if(!isset($_SESSION["admin_username"])){


    if(!isset($_SESSION['loggedin'])|| $_SESSION['loggedin'] !== true) {
        header("Location: adminlogin.php");
        exit;
    }
    header("Location: adminlogin.php");
    exit();
}
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "librarysystems";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$admin_username = $_SESSION["admin_username"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Library System</title>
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
        border-radius: 35px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        background-color: rgba(249, 249, 249, 0.8);
    }
    .Header{
        background-color:Green;
        padding: 15px;
        color:white;
        margin-bottom:15px;
        margin-top:5px;
        border-radius:50px;
    }
    h1 {
        text-align: center;
    }
    form {
        margin-bottom: 30px;
    }
    input[type="text"],
    input[type="number"] {
        width: 97%;
        padding: 10px;
        margin-bottom: 10px;
        border: 1px solid #ccc;
        border-radius: 20px;
    }
    select {
        width: 97%;
        padding: 10px;
        margin-bottom: 10px;
        border: 1px solid #ccc;
        border-radius: 20px;
    }
    .button-container {
        text-align: center;
        margin-top: 20px;
    }
    button[type="submit"],
    .edit-btn,
    .delete-btn {
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        border-radius: 15px;
        text-decoration: none;
    }
    button[type="submit"],
    .edit-btn {
        background-color: Green;
        color: #fff;
    }
    .delete-btn {
        background-color: red;
        color: #fff;
        margin-left: 5px;
    }
    button[type="submit"]:hover,
    .edit-btn:hover {
        background-color: #45a049;
    }
    .delete-btn:hover {
        background-color: #d32f2f;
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
    .btn {
        padding: 10px 20px;
        border: none;
        border-radius: 15px;
        cursor: pointer;
        text-decoration: none;
        color: white;
        background-color: darkred;
        display: inline-block;
        transition: background-color 0.3s;
    }
    .btn:hover {
        background-color: #8b0000;
    }
    .btn:focus {
        outline: none;
    }
</style>
</head>
<body>
<div class="container">
    <div class="Header">
        <h1>MINI - LIBRARY SYSTEM</h1>
    </div>
    <p>Welcome, <?php echo $admin_username; ?></p>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <?php
        $servername = "localhost";
        $username = "root";
        $password = "";
        $database = "librarysystems";
        $conn = new mysqli($servername, $username, $password, $database);
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        if(isset($_GET['edit'])) {
            $edit_id = $_GET['edit'];
            $edit_sql = "SELECT * FROM books WHERE book_id=$edit_id";
            $edit_result = $conn->query($edit_sql);
            $edit_row = $edit_result->fetch_assoc();
            ?>
            <input type="hidden" name="book_id" value="<?php echo $edit_row['book_id']; ?>">
            <input type="text" name="title" placeholder="Title" value="<?php echo $edit_row['title']; ?>" required><br>
            <input type="text" name="author" placeholder="Author" value="<?php echo $edit_row['author']; ?>" required><br>
            <input type="text" name="isbn" placeholder="ISBN" value="<?php echo $edit_row['isbn']; ?>" required><br>
            <input type="number" name="published_year" placeholder="Published Year" value="<?php echo $edit_row['published_year']; ?>" required><br>
            <input type="text" name="genre" placeholder="Genre" value="<?php echo $edit_row['genre']; ?>" required><br>
            <select name="availability" required>
                <option value="Available" <?php if($edit_row['availability'] == 'Available') echo 'selected'; ?>>Available</option>
                <option value="Borrowed" <?php if($edit_row['availability'] == 'Borrowed') echo 'selected'; ?>>Borrowed</option>
            </select><br>
            <button type="submit" name="update" class="edit-btn">Update Book</button>
        <?php } else { ?>
            <input type="text" name="title" placeholder="Title" required><br>
            <input type="text" name="author" placeholder="Author" required><br>
            <input type="text" name="isbn" placeholder="ISBN" required><br>
            <input type="number" name="published_year" placeholder="Published Year" required><br>
            <input type="text" name="genre" placeholder="Genre" required><br>
            <select name="availability" required>
                <option value="Available">Available</option>
                <option value="Borrowed">Borrowed</option>
            </select><br>
            <button type="submit" name="add">Add Book</button>
        <?php } ?>
    </form>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST['add'])) {
            $title = $_POST['title'];
            $author = $_POST['author'];
            $isbn = $_POST['isbn'];
            $published_year = $_POST['published_year'];
            $genre = $_POST['genre'];
            $availability = $_POST['availability'];
            $insert_sql = "INSERT INTO books (title, author, isbn, published_year, genre, availability) VALUES ('$title', '$author', '$isbn', '$published_year', '$genre', '$availability')";
            if ($conn->query($insert_sql) === TRUE) {
                echo "<p>New record created successfully</p>";
            } else {
                echo "<p>Error: " . $insert_sql . "<br>" . $conn->error . "</p>";
            }
        } elseif (isset($_POST['update'])) {
            $id = $_POST['book_id'];
            $title = $_POST['title'];
            $author = $_POST['author'];
            $isbn = $_POST['isbn'];
            $published_year = $_POST['published_year'];
            $genre = $_POST['genre'];
            $availability = $_POST['availability'];
            $update_sql = "UPDATE books SET title='$title', author='$author', isbn='$isbn', published_year='$published_year', genre='$genre', availability='$availability' WHERE book_id=$id";
            if ($conn->query($update_sql) === TRUE) {
                echo "<p>Record updated successfully</p>";
            } else {
                echo "<p>Error: " . $update_sql . "<br>" . $conn->error . "</p>";
            }
        }
    }
    if (isset($_GET['delete'])) {
        $delete_id = $_GET['delete'];
        $delete_sql = "DELETE FROM books WHERE book_id=$delete_id";
        if ($conn->query($delete_sql) === TRUE) {
            echo "<p>Record deleted successfully</p>";
        } else {
            echo "<p>Error deleting record: " . $conn->error . "</p>";
        }
    }
    $sql = "SELECT * FROM books";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        echo "<table>";
        echo "<tr><th>ID</th><th>Title</th><th>Author</th><th>ISBN</th><th>Published Year</th><th>Genre</th><th>Availability</th><th>Action</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row["book_id"] . "</td>";
            echo "<td>" . $row["title"] . "</td>";
            echo "<td>" . $row["author"] . "</td>";
            echo "<td>" . $row["isbn"] . "</td>";
            echo "<td>" . $row["published_year"] . "</td>";
            echo "<td>" . $row["genre"] . "</td>";
            echo "<td>" . $row["availability"] . "</td>";
            echo "<td><a href='?edit=" . $row["book_id"] . "' class='edit-btn'>Edit</a><a href='?delete=" . $row["book_id"] . "' class='delete-btn'>Delete</a></td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No books found</p>";
    }
    $conn->close();
    ?>
<div class="button-container">
    <a href="adminlogout.php" class="btn">Logout</a>
</div>
</div>
</body>
</html>
