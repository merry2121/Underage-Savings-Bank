```php
<?php

session_start();

require_once "../config/database.php";


// Make sure the user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}


// Only guardians can access this page
if (
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] !== "guardian"
) {
    die("Access denied.");
}


$guardian_id = $_SESSION["user_id"];


// Get account ID from URL
$account_id = isset($_GET["account_id"])
    ? (int) $_GET["account_id"]
    : 0;


// Make sure the account belongs to this guardian
$stmt = $conn->prepare(
    "SELECT
        a.id AS account_id,
        a.account_number,
        a.balance,
        a.status,
        u.name AS child_name
     FROM accounts a
     INNER JOIN children c
        ON a.child_id = c.id
     INNER JOIN users u
        ON c.user_id = u.id
     WHERE a.id = ?
       AND c.guardian_id = ?"
);

$stmt->bind_param(
    "ii",
    $account_id,
    $guardian_id
);

$stmt->execute();

$result = $stmt->get_result();

$account = $result->fetch_assoc();

$stmt->close();


// Account does not belong to guardian
if (!$account) {
    die("Account not found or access denied.");
}


// Get transactions
$stmt = $conn->prepare(
    "SELECT
        id,
        type,
        amount,
        description,
        created_at
     FROM transactions
     WHERE account_id = ?
     ORDER BY created_at DESC"
);

$stmt->bind_param(
    "i",
    $account_id
);

$stmt->execute();

$result = $stmt->get_result();

$transactions = [];

while ($row = $result->fetch_assoc()) {
    $transactions[] = $row;
}

$stmt->close();


$page_title = "Transaction History";

require_once "../includes/header.php";

?>


<!-- Page Header -->

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h1 class="fw-bold mb-1">
            Transaction History
        </h1>

        <p class="text-muted mb-0">
            View all transactions for this savings account.
        </p>

    </div>


    <a
        href="dashboard.php"
        class="btn btn-outline-primary"
    >
        Back to Dashboard
    </a>

</div>


<!-- Account Summary -->

<div class="card border-0 shadow-sm mb-4">

    <div class="card-body">

        <div class="row g-3">

            <div class="col-md-4">

                <small class="text-muted">
                    Child
                </small>

                <div class="fw-semibold">

                    <?php
                    echo htmlspecialchars(
                        $account["child_name"]
                    );
                    ?>

                </div>

            </div>


            <div class="col-md-4">

                <small class="text-muted">
                    Account Number
                </small>

                <div class="fw-semibold font-monospace">

                    <?php
                    echo htmlspecialchars(
                        $account["account_number"]
                    );
                    ?>

                </div>

            </div>


            <div class="col-md-4">

                <small class="text-muted">
                    Current Balance
                </small>

                <div class="fs-4 fw-bold">

                    <?php
                    echo number_format(
                        (float) $account["balance"],
                        2
                    );
                    ?>

                </div>

            </div>

        </div>

    </div>

</div>


<!-- Transactions -->

<div class="card border-0 shadow-sm">

    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <h4 class="fw-bold mb-0">
                Transactions
            </h4>

            <span class="badge text-bg-primary">

                <?php
                echo count($transactions);
                ?>

                <?php
                echo count($transactions) === 1
                    ? " Transaction"
                    : " Transactions";
                ?>

            </span>

        </div>


        <?php if (empty($transactions)): ?>

            <div class="text-center py-5">

                <h5>
                    No transactions yet.
                </h5>

                <p class="text-muted">
                    Deposits and withdrawals will appear here.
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
                            $transactions
                            as $transaction
                        ): ?>

                            <tr>


                                <!-- Date -->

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


                                <!-- Type -->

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


                                <!-- Amount -->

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


                                <!-- Description -->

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
