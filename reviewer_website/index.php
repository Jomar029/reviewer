<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];

    if (!empty($name)) {
        $stmt = $conn->prepare("INSERT INTO users (name) VALUES (?)");
        $stmt->bind_param("s", $name);
        $stmt->execute();

        // Redirect to main page with name as a query
        header("Location: main.php?name=" . urlencode($name));
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reviewer Login</title>
<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background: linear-gradient(135deg, #89f7fe, #66a6ff);
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 0;
    }
    .container {
        background: white;
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        width: 350px;
        text-align: center;
    }
    h2 {
        color: #333;
        margin-bottom: 20px;
    }
    input[type="text"] {
        width: 80%;
        padding: 10px;
        margin: 10px 0;
        border: 2px solid #ccc;
        border-radius: 10px;
        font-size: 16px;
        outline: none;
        transition: 0.3s;
    }
    input[type="text"]:focus {
        border-color: #66a6ff;
    }
    button {
        background-color: #66a6ff;
        border: none;
        padding: 10px 20px;
        border-radius: 10px;
        color: white;
        font-size: 16px;
        cursor: pointer;
        transition: 0.3s;
    }
    button:hover {
        background-color: #5591f5;
    }
</style>
</head>
<body>
    <div class="container">
        <h2>SIA KAAWAN MO KAMI</h2>
        <form method="POST">
            <input type="text" name="name" placeholder="Enter your name" required><br>
            <button type="submit">Start Review</button>
        </form>
    </div>
</body>
</html>
