```php
<?php

session_start();

require_once "../config/database.php";


// Make sure the user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}


// Only admins can access this page
if (
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] !== "admin"
) {
    die("Access denied.");
}


// Get total users
$result = $conn->query(
    "SELECT COUNT(*) AS total
     FROM users"
);

$total_users = $result->fetch_assoc()["total"];


// Get total guardians
$result = $conn->query(
    "SELECT COUNT(*) AS total
     FROM users
     WHERE role = 'guardian'"
);

$total_guardians = $result->fetch_assoc()["total"];


// Get total children
$result = $conn->query(
    "SELECT COUNT(*) AS total
     FROM users
     WHERE role = 'child'"
);

$total_children = $result->fetch_assoc()["total"];


// Get total accounts
$result = $conn->query(
    "SELECT COUNT(*) AS total
     FROM accounts"
);

$total_accounts = $result->fetch_assoc()["total"];


// Get total savings
$result = $conn->query(
    "SELECT COALESCE(SUM(balance), 0) AS total
     FROM accounts"
);

$total_savings = $result->fetch_assoc()["total"];


// Get recent transactions
$result = $conn->query(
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
     ORDER BY t.created_at DESC
     LIMIT 10"
);

$recent_transactions = [];

while ($row = $result->fetch_assoc()) {
    $recent_transactions[] = $row;
}


$page_title = "Admin Dashboard";

require_once "../includes/header.php";

?>


<!-- Page Header -->

<div class="mb-4">

    <h1 class="fw-bold mb-1">
        Admin Dashboard
    </h1>

    <p class="text-muted mb-0">
        Overview of the Underage Savings Bank system.
    </p>

</div>


<!-- Statistics -->

<div class="row g-4 mb-4">


    <!-- Total Users -->

    <div class="col-md-6 col-xl-3">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body">

                <p class="text-muted mb-1">
                    Total Users
                </p>

                <h2 class="fw-bold mb-0">
                    <?php echo $total_users; ?>
                </h2>

            </div>

        </div>

    </div>


    <!-- Guardians -->

    <div class="col-md-6 col-xl-3">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body">

                <p class="text-muted mb-1">
                    Guardians
                </p>

                <h2 class="fw-bold mb-0">
                    <?php echo $total_guardians; ?>
                </h2>

            </div>

        </div>

    </div>


    <!-- Children -->

    <div class="col-md-6 col-xl-3">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body">

                <p class="card-text text-muted mb-1">
                    Children
                </p>

                <h2 class="fw-bold mb-0">
                    <?php echo $total_children; ?>
                </h2>

            </div>

        </div>

    </div>


    <!-- Accounts -->

    <div class="col-md-6 col-xl-3">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body">

                <p class="text-muted mb-1">
                    Savings Accounts
                </p>

                <h2 class="fw-bold mb-0">
                    <?php echo $total_accounts; ?>
                </h2>

            </div>

        </div>

    </div>

</div>


<!-- Total Savings -->

<div class="card border-0 shadow-sm mb-4">

    <div class="card-body">

        <p class="text-muted mb-1">
            Total Savings
        </p>

        <h2 class="fw-bold mb-0">

            <?php
            echo number_format(
                (float) $total_savings,
                2
            );
            ?>

        </h2>

    </div>

</div>


<!-- Recent Transactions -->

<div class="card border-0 shadow-sm">

    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <h4 class="fw-bold mb-0">
                Recent Transactions
            </h4>

        </div>


        <?php if (empty($recent_transactions)): ?>

            <div class="text-center py-5">

                <h5>
                    No transactions yet.
                </h5>

                <p class="text-muted">
                    Transactions will appear here.
                </p>

            </div>


        <?php else: ?>


            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">

                        <tr>

                            <th>
                                Date
                            </th>

                            <th>
                                Child
                            </th>

                            <th>
                                Account
                            </th>

                            <th>
                                Type
                            </th>

                            <th>
                                Amount
                            </th>

                            <th>
                                Description
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        <?php foreach (
                            $recent_transactions
                            as $transaction
                        ): ?>

                            <tr>

                                <td>

                                    <?php
                                    echo date(
                                        "M d, Y H:i",
                                        strtotime(
                                            $transaction["created_at"]
                                        )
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


                                <td class="font-monospace">

                                    <?php
                                    echo htmlspecialchars(
                                        $transaction["account_number"]
                                    );
                                    ?>

                                </td>


                                <td>

                                    <?php if (
                                        $transaction["type"]
                                        === "deposit"
                                    ): ?>

                                        <span class="badge text-bg-success">
                                            Deposit
                                        </span>

                                    <?php else: ?>

                                        <span class="badge text-bg-warning">
                                            Withdrawal
                                        </span>

                                    <?php endif; ?>

                                </td>


                                <td>

                                    <?php if (
                                        $transaction["type"]
                                        === "deposit"
                                    ): ?>

                                        <strong class="text-success">

                                            +

                                            <?php
                                            echo number_format(
                                                (float)
                                                $transaction["amount"],
                                                2
                                            );
                                            ?>

                                        </strong>

                                    <?php else: ?>

                                        <strong class="text-danger">

                                            -

                                            <?php
                                            echo number_format(
                                                (float)
                                                $transaction["amount"],
                                                2
                                            );
                                            ?>

                                        </strong>

                                    <?php endif; ?>

                                </td>


                                <td>

                                    <?php if (
                                        !empty(
                                            $transaction["description"]
                                        )
                                    ): ?>

                                        <?php
                                        echo htmlspecialchars(
                                            $transaction["description"]
                                        );
                                        ?>

                                    <?php else: ?>

                                        <span class="text-muted">
                                            No description
                                        </span>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

    </div>

</div>


<?php require_once "../includes/footer.php"; ?>
```
