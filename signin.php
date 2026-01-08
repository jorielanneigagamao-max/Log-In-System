<!DOCTYPE html>
<html>
<head>
    <title>Sign in</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #000000ff;
            text-align: center;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 70%;
            margin: 50px auto;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 30px;
        }

        .card {
            width: 300px;
            background: white;
            border-radius: 25px;
            transition: 0.3s;
            text-align: center;
            padding: 30px 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }

        .card:hover {
            transform: scale(1.05);
        }

        .card h2 {
            margin-bottom: 20px;
        }

        .card input[type="text"],
        .card input[type="password"] {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: rgba(67, 0, 252, 1);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            border: 2px solid rgba(67, 0, 252, 1);
            margin-top: 10px;
            cursor: pointer;
        }

        h1 {
            margin-top: 30px;
            margin-bottom: 50px;
            color: white;
        }
    </style>
</head>
<body>

<h1>Sign in</h1>

<div class="container">
    <div class="card">
        <h2>Welcome Back</h2>
        <form method="post">
            <input type="text" name="username" placeholder="Username" required><br>
            <input type="password" name="password" placeholder="Password" required><br>
            <button class="btn" type="submit">sign in</button>
            <button class="btn" type="button" onclick="window.location.href='index.php'">Back</button>
        </form>
    </div>
</div>

<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = hash("sha256", $_POST['password']); // mao ni ang SHA-256 hashing Algorithm

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $_SESSION['username'] = $username;
        header("Location: welcome.php"); // mo ditsu sa welcome page
        exit();
    } else {
        echo "<p style='color:red;'>Invalid input.</p>";
    }
}
?>
</body>
</html>