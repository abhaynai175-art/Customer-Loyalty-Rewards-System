
<?php
require_once "config/config.php";

$message = "";

$count = $pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn();

if ($count > 0) {
    die("Admin already exists. Setup is disabled.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        $message = "Enter valid details. Password must be at least 8 characters.";
    } else {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                "INSERT INTO admins (name, email, password_hash)
                 VALUES (?, ?, ?)"
            );

            $stmt->execute([$name, $email, $hash]);
            $message = "Admin created successfully! Now delete setup_admin.php.";
        } catch (PDOException $e) {
            $message = "Admin creation failed. Email may already exist.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Create Admin</title>
    <meta charset="UTF-8">
</head>
<body style="font-family:Arial;background:#f2f5f9;padding:30px">
    <div style="max-width:400px;margin:auto;background:white;padding:25px;border-radius:12px">
        <h2>Create First Admin</h2>
        <p><?php echo htmlspecialchars($message); ?></p>

        <form method="POST">
            <input name="name" placeholder="Admin Name" required style="width:100%;padding:12px;margin:8px 0">
            <input type="email" name="email" placeholder="Admin Email" required style="width:100%;padding:12px;margin:8px 0">
            <input type="password" name="password" placeholder="Password (minimum 8 characters)" required style="width:100%;padding:12px;margin:8px 0">
            <button type="submit" style="padding:12px;background:#174b83;color:white;border:0">Create Admin</button>
        </form>
    </div>
</body>
</html>
