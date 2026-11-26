
<?php
session_start();
require_once __DIR__ . "/../config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $stmt = $conn->prepare(
        "SELECT id, full_name, email, password_hash
         FROM customers WHERE email = ?"
    );

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();
    $customer = $result->fetch_assoc();

    if ($customer && password_verify($password, $customer["password_hash"])) {
        session_regenerate_id(true);

        $_SESSION["customer_id"] = $customer["id"];
        $_SESSION["customer_name"] = $customer["full_name"];

        header("Location: dashboard.php");
        exit;
    } else {
        $message = "Incorrect email or password!";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Login | HydroPay</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef4f8;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .container {
            background: white;
            padding: 30px;
            width: 350px;
            border-radius: 12px;
            box-shadow: 0 4px 15px #0002;
        }

        h2 {
            text-align: center;
            color: #087f8c;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #087f8c;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .message {
            color: red;
            text-align: center;
        }

        a {
            color: #087f8c;
        }
    </style>
</head>

<body>
<div class="container">

    <h2>Customer Login</h2>

    <?php if (isset($_GET["registered"])): ?>
        <p style="color:green;text-align:center;">
            Registration successful! Please login.
        </p>
    <?php endif; ?>

    <?php if ($message): ?>
        <p class="message">
            <?= htmlspecialchars($message) ?>
        </p>
    <?php endif; ?>

    <form method="POST">
        <input type="email" name="email"
               placeholder="Email Address" required>

        <input type="password" name="password"
               placeholder="Password" required>

        <button type="submit">Login</button>
    </form>

    <p>Don't have an account?
        <a href="register.php">Register</a>
    </p>

    <p><a href="../index.php">Back to Home</a></p>

</div>
</body>
</html>
