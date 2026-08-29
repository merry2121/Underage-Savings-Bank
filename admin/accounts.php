<?php

session_start();

require_once "../config/database.php";

// Check login
if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

// Only admins
if ($_SESSION["role"] !== "admin") {
    die("Access denied.");
}


// Get all accounts
$stmt = $conn->prepare(
    "SELECT
        a.id,
        a.account_number,
        a.balance,
        a.status,
        u.name AS child_name,
        u.email AS child_email,
        g.name AS guardian_name,
        g.email AS guardian_email
     FROM accounts a
     INNER JOIN children c
        ON a.child_id = c.id
     INNER JOIN users u
        ON c.user_id = u.id
     INNER JOIN users g
        ON c.guardian_id = g.id
     ORDER BY a.id DESC"
);

$stmt->execute();

$result = $stmt->get_result();

$accounts = [];

while ($row = $result->fetch_assoc()) {
    $accounts[] = $row;
}

$stmt->close();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Accounts - Admin</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f4f6f9;
        }

        .navbar {
            background-color: #1f3c88;
            color: white;
            padding: 15px 30px;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            margin-right: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .card {
            background-color: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow:
                0 2px 8px rgba(0,0,0,0.08);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background-color: #f1f3f5;
        }

        .active {
            color: green;
            font-weight: bold;
        }

        .inactive {
            color: red;
            font-weight: bold;
        }

    </style>

</head>

<body>


<div class="navbar">

    <strong>
        Underage Savings Bank
    </strong>

    <br><br>

    <a href="dashboard.php">
        Dashboard
    </a>

    <a href="users.php">
        Users
    </a>

    <a href="../auth/logout.php">
        Logout
    </a>

</div>


<div class="container">

    <div class="card">

        <h1>
            All Savings Accounts
        </h1>


        <?php if (count($accounts) === 0): ?>

            <p>
                No savings accounts found.
            </p>

        <?php else: ?>

            <table>

                <thead>

                    <tr>

                        <th>Account Number</th>

                        <th>Child</th>

                        <th>Child Email</th>

                        <th>Guardian</th>

                        <th>Balance</th>

                        <th>Status</th>

                    </tr>

                </thead>


                <tbody>

                    <?php foreach ($accounts as $account): ?>

                        <tr>

                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $account["account_number"]
                                );
                                ?>
                            </td>


                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $account["child_name"]
                                );
                                ?>
                            </td>


                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $account["child_email"]
                                );
                                ?>
                            </td>


                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $account["guardian_name"]
                                );
                                ?>
                            </td>


                            <td>
                                <?php
                                echo number_format(
                                    (float) $account["balance"],
                                    2
                                );
                                ?>
                            </td>


                            <td>

                                <?php if (
                                    $account["status"]
                                    === "active"
                                ): ?>

                                    <span class="active">
                                        Active
                                    </span>

                                <?php else: ?>

                                    <span class="inactive">
                                        Inactive
                                    </span>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        <?php endif; ?>

    </div>

</div>


</body>

</html>