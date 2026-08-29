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

$message = "";
$message_type = "";


// Get account ID from URL
$account_id = isset($_GET["account_id"])
    ? (int) $_GET["account_id"]
    : 0;


// Make sure this account belongs to this guardian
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


// Handle withdrawal
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $amount = isset($_POST["amount"])
        ? (float) $_POST["amount"]
        : 0;

    $description = isset($_POST["description"])
        ? trim($_POST["description"])
        : "";


    // Validate amount
    if ($amount <= 0) {

        $message =
            "Withdrawal amount must be greater than 0.";

        $message_type = "danger";

    } elseif ($account["status"] !== "active") {

        $message =
            "This account is not active.";

        $message_type = "danger";

    } elseif ($amount > (float) $account["balance"]) {

        $message =
            "Insufficient funds. Available balance: " .
            number_format(
                (float) $account["balance"],
                2
            );

        $message_type = "danger";

    } elseif ($amount > 100000000) {

        $message =
            "Withdrawal amount is too large.";

        $message_type = "danger";

    } else {

        // Start database transaction
        $conn->begin_transaction();

        try {

            // Re-check the balance while inside
            // the transaction
            $stmt = $conn->prepare(
                "SELECT balance
                 FROM accounts
                 WHERE id = ?
                 FOR UPDATE"
            );

            $stmt->bind_param(
                "i",
                $account_id
            );

            $stmt->execute();

            $result = $stmt->get_result();

            $current_account =
                $result->fetch_assoc();

            $stmt->close();


            if (!$current_account) {

                throw new Exception(
                    "Account not found."
                );

            }


            $current_balance =
                (float) $current_account["balance"];


            // Check balance again
            if ($amount > $current_balance) {

                throw new Exception(
                    "Insufficient funds."
                );

            }


            // Create withdrawal transaction
            $type = "withdrawal";

            $stmt = $conn->prepare(
                "INSERT INTO transactions
                (account_id, type, amount, description)
                VALUES (?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "isds",
                $account_id,
                $type,
                $amount,
                $description
            );

            $stmt->execute();

            $stmt->close();


            // Reduce account balance
            $stmt = $conn->prepare(
                "UPDATE accounts
                 SET balance = balance - ?
                 WHERE id = ?"
            );

            $stmt->bind_param(
                "di",
                $amount,
                $account_id
            );

            $stmt->execute();

            $stmt->close();


            // Commit everything
            $conn->commit();


            // Update displayed balance
            $account["balance"] =
                $current_balance - $amount;


            $message =
                "Withdrawal successful! " .
                number_format(
                    $amount,
                    2
                ) .
                " has been withdrawn.";

            $message_type = "success";

        } catch (Exception $e) {

            // Undo changes
            $conn->rollback();

            $message =
                $e->getMessage();

            $message_type = "danger";
        }
    }
}


$page_title = "Withdraw Money";

require_once "../includes/header.php";

?>


<!-- Page Header -->

<div class="mb-4">

    <h1 class="fw-bold mb-1">
        Withdraw Money
    </h1>

    <p class="text-muted">
        Withdraw money from your child's savings account.
    </p>

</div>


<div class="row g-4">


    <!-- Account Information -->

    <div class="col-md-5">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body p-4">

                <h5 class="fw-bold mb-4">
                    Account Information
                </h5>


                <div class="mb-3">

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


                <div class="mb-3">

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


                <div class="mb-3">

                    <small class="text-muted">
                        Available Balance
                    </small>

                    <div class="fs-3 fw-bold">

                        <?php
                        echo number_format(
                            (float) $account["balance"],
                            2
                        );
                        ?>

                    </div>

                </div>


                <div>

                    <small class="text-muted">
                        Account Status
                    </small>

                    <div class="mt-1">

                        <?php if (
                            $account["status"] === "active"
                        ): ?>

                            <span class="badge text-bg-success">
                                Active
                            </span>

                        <?php else: ?>

                            <span class="badge text-bg-secondary">
                                Inactive
                            </span>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- Withdrawal Form -->

    <div class="col-md-7">

        <div class="card border-0 shadow-sm">

            <div class="card-body p-4">

                <h5 class="fw-bold mb-4">
                    Make a Withdrawal
                </h5>


                <?php if (!empty($message)): ?>

                    <div
                        class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show"
                        role="alert"
                    >

                        <?php
                        echo htmlspecialchars(
                            $message
                        );
                        ?>

                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"
                        ></button>

                    </div>

                <?php endif; ?>


                <?php if (
                    $account["status"] === "active"
                ): ?>

                    <form method="POST">


                        <!-- Amount -->

                        <div class="mb-3">

                            <label
                                for="amount"
                                class="form-label fw-semibold"
                            >
                                Withdrawal Amount
                            </label>

                            <input
                                type="number"
                                id="amount"
                                name="amount"
                                class="form-control form-control-lg"
                                step="0.01"
                                min="0.01"
                                max="<?php echo min(
                                    100000000,
                                    (float) $account["balance"]
                                ); ?>"
                                placeholder="0.00"
                                required
                            >

                            <div class="form-text">
                                Maximum available:
                                <strong>
                                    <?php
                                    echo number_format(
                                        (float) $account["balance"],
                                        2
                                    );
                                    ?>
                                </strong>
                            </div>

                        </div>


                        <!-- Description -->

                        <div class="mb-4">

                            <label
                                for="description"
                                class="form-label fw-semibold"
                            >
                                Description
                            </label>

                            <input
                                type="text"
                                id="description"
                                name="description"
                                class="form-control"
                                maxlength="255"
                                placeholder="e.g. School expense"
                            >

                            <div class="form-text">
                                Optional.
                            </div>

                        </div>


                        <!-- Buttons -->

                        <div class="d-flex gap-2">

                            <button
                                type="submit"
                                class="btn btn-warning"
                            >
                                Withdraw Money
                            </button>


                            <a
                                href="dashboard.php"
                                class="btn btn-outline-secondary"
                            >
                                Cancel
                            </a>

                        </div>


                    </form>

                <?php else: ?>

                    <div class="alert alert-warning">

                        This account is currently inactive.
                        Withdrawals are not available.

                    </div>

                    <a
                        href="dashboard.php"
                        class="btn btn-outline-secondary"
                    >
                        Back to Dashboard
                    </a>

                <?php endif; ?>

            </div>

        </div>

    </div>

</div>


<?php require_once "../includes/footer.php"; ?>
```
