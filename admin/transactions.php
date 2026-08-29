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


// Get all transactions
$stmt = $conn->prepare(
    "SELECT
        t.id,
        t.type,
        t.amount,
        t.description,
        t.created_at,
        a.account_number,
        u.name AS child_name
     FROM transactions t
     INNER JOIN accounts a
        ON t.account_id = a.id
     INNER JOIN children c
        ON a.child_id = c.id
     INNER JOIN users u
        ON c.user_id = u.id
     ORDER BY t.created_at DESC, t.id DESC"
);

$stmt->execute();

$result = $stmt->get_result();

$transactions = [];

while ($row = $result->fetch_assoc()) {
    $transactions[] = $row;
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

    <title>Transactions - Admin</title>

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
            background: white;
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

        .deposit {
            color: green;
            font-weight: bold;
        }

        .withdrawal {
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

    <a href="accounts.php">
        Accounts
    </a>

    <a href="../auth/logout.php">
        Logout
    </a>

</div>


<div class="container">

    <div class="card">

        <h1>
            All Transactions
        </h1>


        <?php if (count($transactions) === 0): ?>

            <p>
                No transactions found.
            </p>

        <?php else: ?>

            <table>

                <thead>

                    <tr>

                        <th>Date</th>

                        <th>Account</th>

                        <th>Child</th>

                        <th>Type</th>

                        <th>Amount</th>

                        <th>Description</th>

                    </tr>

                </thead>


                <tbody>

                    <?php foreach ($transactions as $transaction): ?>

                        <tr>

                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $transaction["created_at"]
                                );
                                ?>
                            </td>


                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $transaction["account_number"]
                                );
                                ?>
                            </td>


                            <td>
                                <?php
                                echo htmlspecialchars(
                                    $transaction["child_name"]
                                );
                                ?>
                            </td>


                            <td>

                                <?php if (
                                    $transaction["type"]
                                    === "deposit"
                                ): ?>

                                    <span class="deposit">
                                        Deposit
                                    </span>

                                <?php else: ?>

                                    <span class="withdrawal">
                                        Withdrawal
                                    </span>

                                <?php endif; ?>

                            </td>


                            <td>

                                <?php if (
                                    $transaction["type"]
                                    === "deposit"
                                ): ?>

                                    <span class="deposit">

                                        +

                                        <?php
                                        echo number_format(
                                            (float)
                                            $transaction["amount"],
                                            2
                                        );
                                        ?>

                                    </span>

                                <?php else: ?>

                                    <span class="withdrawal">

                                        -

                                        <?php
                                        echo number_format(
                                            (float)
                                            $transaction["amount"],
                                            2
                                        );
                                        ?>

                                    </span>

                                <?php endif; ?>

                            </td>


                            <td>

                                <?php

                                if (
                                    !empty(
                                        $transaction["description"]
                                    )
                                ) {

                                    echo htmlspecialchars(
                                        $transaction["description"]
                                    );

                                } else {

                                    echo "—";

                                }

                                ?>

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