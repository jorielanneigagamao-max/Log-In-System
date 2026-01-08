<?php
session_start();
if (!isset($_SESSION['username'])) {
    header(header: "Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Welcome</title>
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
            width: 400px;
            background: white;
            border-radius: 25px;
            transition: 0.3s;
            text-align: center;
            padding: 40px 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }

        .card:hover {
            transform: scale(1.05);
        }

        .card h1 {
            margin-bottom: 20px;
            color: rgba(67, 0, 252, 1);
        }

        .card p {
            margin-bottom: 20px;
            font-size: 16px;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: rgba(67, 0, 252, 1);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            border: 2px solid rgba(67, 0, 252, 1);
            cursor: pointer;
        }

        h1.page-title {
            margin-top: 30px;
            margin-bottom: 50px;
            color: white;
        }
    </style>
</head>
<body>

<h1 class="page-title">Welcome Page</h1>

<div class="container">
    <div class="card">
        <h1>WELCOME, <?php echo htmlspecialchars(string: $_SESSION['username']); ?>!</h1>
        <p>You have successfully Signed in.</p>
        <a class="btn" href="dashboard.php">Go to Dashboard</a>
    </div>
</div>

</body>
</html>