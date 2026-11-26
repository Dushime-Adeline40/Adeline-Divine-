
<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../config/database.php";

// Total revenue
$revenueQuery = $conn->query(
    "SELECT COALESCE(SUM(amount_paid), 0) AS total
     FROM transactions"
);
$totalRevenue = $revenueQuery->fetch_assoc()["total"];

// Successful cups
$cupsQuery = $conn->query(
    "SELECT COUNT(*) AS total
     FROM transactions
     WHERE status = 'completed'"
);
$totalCups = $cupsQuery->fetch_assoc()["total"];

// Total water dispensed
$waterQuery = $conn->query(
    "SELECT COALESCE(SUM(volume_ml), 0) AS total
     FROM transactions"
);
$totalWater = $waterQuery->fetch_assoc()["total"];

// Aborted transactions
$abortedQuery = $conn->query(
    "SELECT COUNT(*) AS total
     FROM transactions
     WHERE status = 'aborted'"
);
$totalAborted = $abortedQuery->fetch_assoc()["total"];

// Machine status
$machineQuery = $conn->query(
    "SELECT machine_online, tank_level
     FROM machine_status
     ORDER BY id DESC
     LIMIT 1"
);
$machine = $machineQuery->fetch_assoc();

$machineOnline = $machine ? (int)$machine["machine_online"] : 0;
$tankLevel = $machine ? (float)$machine["tank_level"] : 0;

// Recent transactions
$transactions = $conn->query(
    "SELECT id, amount_paid, volume_ml, status, created_at
     FROM transactions
     ORDER BY id DESC
     LIMIT 10"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HydroPay Admin Dashboard</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        header {
            background: #075985;
            color: white;
            padding: 22px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        header h2 {
            font-size: 23px;
        }

        .logout {
            background: #dc2626;
            color: white;
            padding: 10px 18px;
            text-decoration: none;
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

        .welcome p {
            color: #64748b;
            margin-top: 7px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #0000000d;
        }

        .stat-card p {
            color: #64748b;
            font-size: 14px;
        }

        .stat-card h2 {
            margin-top: 12px;
            font-size: 27px;
            color: #075985;
        }

        .machine {
            background: white;
            padding: 22px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 3px 12px #0000000d;
        }

        .online {
            color: #16a34a;
            font-weight: bold;
        }

        .offline {
            color: #dc2626;
            font-weight: bold;
        }

        .table-card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            overflow-x: auto;
            box-shadow: 0 3px 12px #0000000d;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 18px;
            min-width: 650px;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background: #e0f2fe;
            color: #075985;
        }

        .completed {
            color: #16a34a;
            font-weight: bold;
        }

        .aborted, .failed {
            color: #dc2626;
            font-weight: bold;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #64748b;
        }

        @media(max-width: 600px) {
            header h2 {
                font-size: 19px;
            }

            .container {
                width: 94%;
            }
        }
    </style>
</head>

<body>

<header>
    <h2>💧 HydroPay Admin Dashboard</h2>
    <a href="logout.php" class="logout">Logout</a>
</header>

<div class="container">

    <div class="welcome">
        <h2>Welcome, <?= htmlspecialchars($_SESSION["admin_username"]) ?>!</h2>
        <p>Monitor your water vending system and transactions.</p>
    </div>

    <div class="stats">

        <div class="stat-card">
            <p>Total Revenue</p>
            <h2><?= number_format((float)$totalRevenue) ?> RWF</h2>
        </div>

        <div class="stat-card">
            <p>Successful Cups</p>
            <h2><?= number_format((int)$totalCups) ?></h2>
        </div>

        <div class="stat-card">
            <p>Total Water Dispensed</p>
            <h2><?= number_format((int)$totalWater) ?> ml</h2>
        </div>

        <div class="stat-card">
            <p>Aborted Transactions</p>
            <h2><?= number_format((int)$totalAborted) ?></h2>
        </div>

    </div>

    <div class="machine">
        <h3>Machine Information</h3>
        <p style="margin-top:15px;">
            Machine Status:
            <?php if ($machineOnline): ?>
                <span class="online">● Online</span>
            <?php else: ?>
                <span class="offline">● Offline</span>
            <?php endif; ?>
        </p>

        <p style="margin-top:10px;">
            Tank Level:
            <strong><?= number_format($tankLevel, 1) ?>%</strong>
        </p>
    </div>

    <div class="table-card">
        <h3>Recent Transactions</h3>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Amount</th>
                    <th>Water Volume</th>
                    <th>Status</th>
                    <th>Date & Time</th>
                </tr>
            </thead>

            <tbody>
                <?php if ($transactions && $transactions->num_rows > 0): ?>

                    <?php while ($row = $transactions->fetch_assoc()): ?>
                        <tr>
                            <td>#<?= (int)$row["id"] ?></td>

                            <td>
                                <?= number_format((float)$row["amount_paid"]) ?> RWF
                            </td>

                            <td>
                                <?= number_format((int)$row["volume_ml"]) ?> ml
                            </td>

                            <td class="<?= htmlspecialchars($row["status"]) ?>">
                                <?= htmlspecialchars(ucfirst($row["status"])) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row["created_at"]) ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="5">No transactions recorded yet.</td>
                    </tr>

                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<footer>
    © 2026 HydroPay IoT - Smart Water Vending System
</footer>

</body>
</html>
