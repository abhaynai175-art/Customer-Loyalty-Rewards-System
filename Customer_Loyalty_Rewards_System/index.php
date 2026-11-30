
<?php
require_once "config/config.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Customer Loyalty Rewards System</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f5f9;
            text-align: center;
            padding: 80px 20px;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            max-width: 600px;
            margin: auto;
            box-shadow: 0 4px 15px #ccc;
        }
        h1 { color: #174b83; }
        a {
            display: inline-block;
            background: #174b83;
            color: white;
            padding: 12px 25px;
            margin: 10px;
            border-radius: 6px;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Customer Loyalty Rewards System</h1>
        <p>Welcome! Earn coins and redeem exciting rewards.</p>
        <a href="register.php">Register</a>
        <a href="login.php">Login</a>
    </div>
</body>
</html>
