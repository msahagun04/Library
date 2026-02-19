<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>
<style>
    body {
        font-family: Arial, sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        background-image: url("library.jpg");
    }
    .container {
        max-width: 400px;
        padding: 60px;
        border: 2px solid #ccc;
        border-radius: 30px;
        background-color: #f9f9f9;
        background-color: rgba(249, 249, 249, 0.8);
    }
    .btn-container {
        text-align: center;
    }
    .btn {
        display: inline-block;
        padding: 10px 20px;
        background-color: #007bff;
        color: #fff;
        text-decoration: none;
        border-radius: 25px;
        margin: 10px;
    }
    .btn:hover {
        background-color: #0056b3;
    }
</style>
</head>
<body>
<div class="container">
    <h1>Welcome to the QuestMinds Library</h1>
    <p>Please select your role:</p>
    <div class="btn-container">
        <a href="adminregister.php?type=admin" class="btn">Admin</a>
        <a href="UserRegister.php?type=user" class="btn">User</a>
    </div>
</div>
</body>
</html>
