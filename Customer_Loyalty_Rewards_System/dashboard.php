
<?php
session_start();
require_once  "config/config.php";

if (!isset($_SESSION["customer_id"])) {
    header("Location: login.php");
    exit;
}

$customerId = $_SESSION["customer_id"];
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $token = trim($_POST["qr_token"] ?? "");

    if ($token === "") {
        $message = "Please enter a QR code token.";
    } else {
        try {
            $pdo->beginTransaction();

            $tokenHash = hash("sha256", $token);

            $stmt = $pdo->prepare(
                "SELECT * FROM qr_codes WHERE token_hash = ? FOR UPDATE"
            );
            $stmt->execute([$tokenHash]);
            $qr = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$qr || $qr["status"] !== "unused") {
                $fraud = $pdo->prepare(
                    "INSERT INTO fraud_logs
                    (customer_id, attempted_token_hash, reason, ip_address)
                    VALUES (?, ?, ?, ?)"
                );
                $reason = !$qr ? "Invalid QR token" : "QR token already used or disabled";
                $fraud->execute([
                    $customerId,
                    $tokenHash,
                    $reason,
                    $_SERVER["REMOTE_ADDR"] ?? null
                ]);

                $pdo->commit();
                $message = "Invalid or already claimed QR code.";
            } else {
                $coins = random_int(5, 50);

                $updateQR = $pdo->prepare(
                    "UPDATE qr_codes
                     SET status = 'used', coins_awarded = ?,
                         claimed_by = ?, claimed_at = NOW()
                     WHERE qr_id = ? AND status = 'unused'"
                );
                $updateQR->execute([$coins, $customerId, $qr["qr_id"]]);

                if ($updateQR->rowCount() !== 1) {
                    throw new Exception("QR code could not be claimed.");
                }

                $wallet = $pdo->prepare(
                    "UPDATE wallets SET balance = balance + ?
                     WHERE customer_id = ?"
                );
                $wallet->execute([$coins, $customerId]);

                if ($wallet->rowCount() !== 1) {
                    throw new Exception("Wallet not found.");
                }

                $history = $pdo->prepare(
                    "INSERT INTO coin_transactions
                    (customer_id, amount, transaction_type, description, qr_id)
                    VALUES (?, ?, 'earned', ?, ?)"
                );
                $history->execute([
                    $customerId,
                    $coins,
                    "Coins earned from QR code",
                    $qr["qr_id"]
                ]);

                $pdo->commit();
                $message = "Congratulations! You earned " . $coins . " coins.";
            }
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $message = "Something went wrong. Please try again.";
        }
    }
}

$stmt = $pdo->prepare(
    "SELECT balance FROM wallets WHERE customer_id = ?"
);
$stmt->execute([$customerId]);
$wallet = $stmt->fetch(PDO::FETCH_ASSOC);
$balance = $wallet ? $wallet["balance"] : 0;

$stmt = $pdo->prepare(
    "SELECT * FROM coin_transactions
     WHERE customer_id = ? ORDER BY created_at DESC LIMIT 10"
);
$stmt->execute([$customerId]);
$transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Customer Dashboard</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: Arial;
            background: #f2f5f9;
            margin: 0;
        }
        header {
            background: #174b83;
            color: white;
            padding: 18px;
        }
        .container {
            max-width: 850px;
            margin: 30px auto;
            padding: 15px;
        }
        .card {
            background: white;
            padding: 22px;
            margin-bottom: 20px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #ddd;
        }
        input, button {
            padding: 12px;
            box-sizing: border-box;
        }
        input { width: 100%; margin: 10px 0; }
        button {
            background: #174b83;
            color: white;
            border: 0;
            cursor: pointer;
        }
        a { color: white; }
        table { width: 100%; border-collapse: collapse; }
        td, th { padding: 10px; border-bottom: 1px solid #ddd; text-align: left; }
    </style>
</head>
<body>
<header>
    <h2>Customer Loyalty Rewards System</h2>
    Welcome, <?php echo htmlspecialchars($_SESSION["customer_name"]); ?>
    | <a href="logout.php">Logout</a>
</header>

<div class="container">
    <div class="card">
        <h2>Your Coin Wallet</h2>
        <h1><?php echo (int)$balance; ?> Coins</h1>
    </div>

    <div class="card">
        <h2>Claim Your QR Reward</h2>
        <p>Enter the unique token printed with your product.</p>

        <p><?php echo htmlspecialchars($message); ?></p>

        <form method="POST">
            <input type="text" name="qr_token"
                   placeholder="Enter QR code token" required>
            <button type="submit">Claim Coins</button>
        </form>
    </div>

    <div class="card">
        <h2>Recent Coin Transactions</h2>
        <table>
            <tr>
                <th>Description</th>
                <th>Coins</th>
                <th>Date</th>
            </tr>
            <?php foreach ($transactions as $row): ?>
            <tr>
                <td><?php echo htmlspecialchars($row["description"]); ?></td>
                <td><?php echo (int)$row["amount"]; ?></td>
                <td><?php echo htmlspecialchars($row["created_at"]); ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>
</body>
</html>
