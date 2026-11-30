
<?php
require_once "config/config.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $password = $_POST["password"];

    if ($name === "" || $email === "" || $phone === "" || $password === "") {
        $message = "All fields are required.";
    } else {
        try {
            $pdo->beginTransaction();

            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                "INSERT INTO customers (name, email, phone, password_hash)
                 VALUES (?, ?, ?, ?)"
            );
            $stmt->execute([$name, $email, $phone, $hash]);

            $customerId = $pdo->lastInsertId();

            $wallet = $pdo->prepare(
                "INSERT INTO wallets (customer_id, balance) VALUES (?, 0)"
            );
            $wallet->execute([$customerId]);

            $pdo->commit();

            $message = "Registration successful! You can now login.";

        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $message = "Registration failed. Email or phone may already exist.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Customer Registration</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: Arial;
            background: #f2f5f9;
            padding: 30px 15px;
        }
        .box {
            max-width: 420px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #ccc;
        }
        input, button {
            width: 100%;
            padding: 12px;
            margin: 9px 0;
            box-sizing: border-box;
        }
        button {
            background: #174b83;
            color: white;
            border: 0;
            cursor: pointer;
        }
        h2 { text-align: center; }
        a { color: #174b83; }
    </style>
</head>
<body>
<div class="box">
    <h2>Create Account</h2>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="text" name="phone" placeholder="Phone Number" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Register</button>
    </form>

    <p>Already registered? <a href="login.php">Login Here</a></p>
</div>
</body>
</html>
