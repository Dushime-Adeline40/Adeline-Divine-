
<?php
session_start();

if (!isset($_SESSION["customer_id"])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../config/database.php";

$customer_id = $_SESSION["customer_id"];
$customer_name = $_SESSION["customer_name"] ?? "Customer";

// Get customer's transactions
$stmt = $conn->prepare(
    "SELECT COUNT(*) AS total_transactions,
            COALESCE(SUM(CASE WHEN status = 'completed'
            THEN amount_paid ELSE 0 END), 0) AS total_spent,
            COALESCE(SUM(CASE WHEN status = 'completed'
            THEN volume_ml ELSE 0 END), 0) AS total_water
     FROM transactions
     WHERE customer_id = ?"
);

$stmt->bind_param("i", $customer_id);
$stmt->execute();
$stats = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Get recent transactions
$stmt = $conn->prepare(
    "SELECT amount_paid, volume_ml, status, created_at
     FROM transactions
     WHERE customer_id = ?
     ORDER BY created_at DESC
     LIMIT 10"
);

$stmt->bind_param("i", $customer_id);
$stmt->execute();
$transactions = $stmt->get_result();

// Get machine status
$machine = $conn->query(
    "SELECT machine_online, tank_level
     FROM machine_status
     ORDER BY id DESC LIMIT 1"
)->fetch_assoc();

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Customer Dashboard | HydroPay</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f2f7fa;
    color: #263746;
}

header {
    background: #087f8c;
    color: white;
    padding: 20px 6%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}

header h2 {
    margin: 0;
}

header a {
    color: white;
    text-decoration: none;
    background: #05636d;
    padding: 10px 16px;
    border-radius: 6px;
}

.container {
    width: 90%;
    max-width: 1200px;
    margin: 30px auto;
}

.welcome {
    margin-bottom: 25px;
}

.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
    gap: 20px;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 12px #00000010;
}

.card h3 {
    color: #647987;
    font-size: 15px;
}

.card p {
    color: #087f8c;
    font-size: 27px;
    font-weight: bold;
    margin-bottom: 0;
}

.section {
    background: white;
    padding: 25px;
    margin-top: 30px;
    border-radius: 12px;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 550px;
}

th, td {
    padding: 14px;
    text-align: left;
    border-bottom: 1px solid #eee;
}

th {
    background: #eaf5f6;
}

.status {
    font-weight: bold;
}

.online {
    color: green;
}

.offline {
    color: red;
}

footer {
    text-align: center;
    padding: 25px;
    color: #718096;
}

@media(max-width: 600px) {
    header {
        padding: 18px 5%;
    }
}
</style>
</head>

<body>

<header>
    <h2>💧 HydroPay IoT</h2>
    <a href="logout.php">Logout</a>
</header>

<div class="container">

    <div class="welcome">
        <h1>Welcome, <?= htmlspecialchars($customer_name) ?>!</h1>
        <p>Manage your water purchases and view your transactions.</p>
    </div>

    <div class="cards">

        <div class="card">
            <h3>Total Money Spent</h3>
            <p><?= number_format((float)$stats["total_spent"], 0) ?> RWF</p>
        </div>

        <div class="card">
            <h3>Total Water Purchased</h3>
            <p><?= number_format((float)$stats["total_water"] / 1000, 2) ?> L</p>
        </div>

        <div class="card">
            <h3>Total Transactions</h3>
            <p><?= (int)$stats["total_transactions"] ?></p>
        </div>

        <div class="card">
            <h3>Machine Status</h3>
            <p class="status <?= !empty($machine["machine_online"]) ? 'online' : 'offline' ?>">
                <?= !empty($machine["machine_online"]) ? 'ONLINE' : 'OFFLINE' ?>
            </p>
            <small>
                Tank level:
                <?= htmlspecialchars((string)($machine["tank_level"] ?? 0)) ?>%
            </small>
        </div>

    </div>

    <div class="section">
        <h2>Recent Transactions</h2>

        <table>
            <thead>
                <tr>
                    <th>Amount (RWF)</th>
                    <th>Water (Litres)</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody>
            <?php if ($transactions->num_rows > 0): ?>
                <?php while ($row = $transactions->fetch_assoc()): ?>
                <tr>
                    <td><?= number_format((float)$row["amount_paid"], 0) ?></td>
                    <td><?= number_format((float)$row["volume_ml"] / 1000, 2) ?></td>
                    <td><?= htmlspecialchars($row["status"]) ?></td>
                    <td><?= htmlspecialchars($row["created_at"]) ?></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4">No transactions found yet.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<footer>
    &copy; <?= date("Y") ?> HydroPay IoT. All Rights Reserved.
</footer>

</body>
</html>
