```php
<?php

session_start();

require_once "../config/database.php";


// Check if user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}


// Only children can access this page
if (
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] !== "child"
) {
    die("Access denied.");
}


$user_id = $_SESSION["user_id"];


// Get child information and account
$stmt = $conn->prepare(
    "SELECT
        u.name,
        u.email,
        c.date_of_birth,
        a.id AS account_id,
        a.account_number,
        a.balance,
        a.status
     FROM users u
     INNER JOIN children c
        ON u.id = c.user_id
     INNER JOIN accounts a
        ON c.id = a.child_id
     WHERE u.id = ?"
);

$stmt->bind_param(
    "i",
    $user_id
);

$stmt->execute();

$result = $stmt->get_result();

$child = $result->fetch_assoc();

$stmt->close();


// Make sure account exists
if (!$child) {
    die("Child account information not found.");
}


$page_title = "My Savings Dashboard";

require_once "../includes/header.php";

?>


<!-- Welcome -->

<div class="mb-4">

    <h1 class="fw-bold mb-1">

        Welcome,
        <?php
        echo htmlspecialchars(
            $child["name"]
        );
        ?>!

    </h1>

    <p class="text-muted mb-0">
        Welcome to your savings dashboard.
    </p>

</div>


<!-- Summary Cards -->

<div class="row g-4 mb-4">


    <!-- Balance -->

    <div class="col-md-6">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body p-4">

                <p class="text-muted mb-2">
                    Account Balance
                </p>

                <h2 class="fw-bold mb-0">

                    <?php
                    echo number_format(
                        (float) $child["balance"],
                        2
                    );
                    ?>

                </h2>

            </div>

        </div>

    </div>


    <!-- Account Number -->

    <div class="col-md-6">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body p-4">

                <p class="text-muted mb-2">
                    Account Number
                </p>

                <h5 class="fw-bold font-monospace mb-0">

                    <?php
                    echo htmlspecialchars(
                        $child["account_number"]
                    );
                    ?>

                </h5>

            </div>

        </div>

    </div>

</div>


<!-- Account Information -->

<div class="card border-0 shadow-sm mb-4">

    <div class="card-body p-4">

        <h4 class="fw-bold mb-4">
            My Account
        </h4>


        <div class="row g-4">


            <!-- Name -->

            <div class="col-md-6">

                <small class="text-muted">
                    Name
                </small>

                <div class="fw-semibold">

                    <?php
                    echo htmlspecialchars(
                        $child["name"]
                    );
                    ?>

                </div>

            </div>


            <!-- Email -->

            <div class="col-md-6">

                <small class="text-muted">
                    Email
                </small>

                <div class="fw-semibold">

                    <?php
                    echo htmlspecialchars(
                        $child["email"]
                    );
                    ?>

                </div>

            </div>


            <!-- Date of Birth -->

            <div class="col-md-6">

                <small class="text-muted">
                    Date of Birth
                </small>

                <div class="fw-semibold">

                    <?php
                    echo htmlspecialchars(
                        $child["date_of_birth"]
                    );
                    ?>

                </div>

            </div>


            <!-- Account Number -->

            <div class="col-md-6">

                <small class="text-muted">
                    Account Number
                </small>

                <div class="fw-semibold font-monospace">

                    <?php
                    echo htmlspecialchars(
                        $child["account_number"]
                    );
                    ?>

                </div>

            </div>


            <!-- Status -->

            <div class="col-md-6">

                <small class="text-muted">
                    Account Status
                </small>

                <div class="mt-1">

                    <?php if (
                        $child["status"] === "active"
                    ): ?>

                        <span class="badge text-bg-success">
                            Active
                        </span>

                    <?php else: ?>

                        <span class="badge text-bg-secondary">
                            <?php
                            echo htmlspecialchars(
                                ucfirst(
                                    $child["status"]
                                )
                            );
                            ?>
                        </span>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </div>

</div>


<!-- Savings Information -->

<div class="card border-0 shadow-sm">

    <div class="card-body p-4">

        <h4 class="fw-bold mb-3">
            My Savings
        </h4>

        <p class="text-muted">

            Your guardian manages deposits and withdrawals
            for your savings account.

        </p>


        <a
            href="transactions.php"
            class="btn btn-primary"
        >
            View My Transactions
        </a>

    </div>

</div>


<?php require_once "../includes/footer.php"; ?>
```
