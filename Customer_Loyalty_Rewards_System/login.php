
<?php
session_start();
require_once "config/config.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $stmt = $pdo->prepare(
        "SELECT * FROM customers WHERE email = ? AND status = 'active'"
    );
    $stmt->execute([$email]);
    $customer = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($customer && password_verify($password, $customer["password_hash"])) {
        session_regenerate_id(true);
        $_SESSION["customer_id"] = $customer["customer_id"];
        $_SESSION["customer_name"] = $customer["name"];

        header("Location: dashboard.php");
        exit;
    } else {
        $message = "Invalid email or password.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Customer Login</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: Arial;
            background: #f2f5f9;
            padding: 30px 15px;
        }
        .box {
            max-width: 400px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #ccc;
        }
        input, button {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            box-sizing: border-box;
        }
        button {
            background: #174b83;
            color: white;
            border: 0;
            cursor: pointer;
        }
    </style>
</head>
<body>
<div class="box">
    <h2>Customer Login</h2>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

    <p>New customer? <a href="register.php">Register Here</a></p>
</div>
</body>
</html>
