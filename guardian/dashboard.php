```php
<?php

session_start();

require_once "../config/database.php";


// Check login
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


// Get guardian's children and their accounts
$stmt = $conn->prepare(
    "SELECT
        c.id AS child_id,
        u.name AS child_name,
        u.email AS child_email,
        c.date_of_birth,
        a.id AS account_id,
        a.account_number,
        a.balance,
        a.status
     FROM children c
     INNER JOIN users u
        ON c.user_id = u.id
     LEFT JOIN accounts a
        ON c.id = a.child_id
     WHERE c.guardian_id = ?
     ORDER BY u.name ASC"
);

$stmt->bind_param("i", $guardian_id);

$stmt->execute();

$result = $stmt->get_result();

$children = [];

while ($row = $result->fetch_assoc()) {
    $children[] = $row;
}

$stmt->close();


// Calculate statistics
$number_of_children = count($children);

$total_savings = 0;

foreach ($children as $child) {

    if ($child["balance"] !== null) {
        $total_savings += (float) $child["balance"];
    }
}


$page_title = "Guardian Dashboard";

require_once "../includes/header.php";

?>


<!-- Page Header -->

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h1 class="fw-bold mb-1">
            Guardian Dashboard
        </h1>

        <p class="text-muted mb-0">
            Manage your children's savings accounts.
        </p>

    </div>


    <a
        href="create_child.php"
        class="btn btn-primary"
    >
        + Add Child
    </a>

</div>


<!-- Success Message -->

<?php if (isset($_GET["success"])): ?>

    <div
        class="alert alert-success alert-dismissible fade show"
        role="alert"
    >

        <?php
        echo htmlspecialchars($_GET["success"]);
        ?>

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert"
        ></button>

    </div>

<?php endif; ?>


<!-- Statistics -->

<div class="row g-4 mb-4">


    <!-- Number of Children -->

    <div class="col-md-6">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body">

                <p class="text-muted mb-1">
                    My Children
                </p>

                <h2 class="fw-bold mb-0">
                    <?php echo $number_of_children; ?>
                </h2>

            </div>

        </div>

    </div>


    <!-- Total Savings -->

    <div class="col-md-6">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body">

                <p class="text-muted mb-1">
                    Total Savings
                </p>

                <h2 class="fw-bold mb-0">

                    <?php
                    echo number_format(
                        $total_savings,
                        2
                    );
                    ?>

                </h2>

            </div>

        </div>

    </div>

</div>


<!-- Children's Accounts -->

<div class="card border-0 shadow-sm">

    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <h4 class="fw-bold mb-0">
                My Children's Accounts
            </h4>

            <span class="badge text-bg-primary">
                <?php echo $number_of_children; ?>
                <?php echo $number_of_children === 1 ? "Child" : "Children"; ?>
            </span>

        </div>


        <?php if (empty($children)): ?>

            <!-- No Children -->

            <div class="text-center py-5">

                <h5>
                    No children registered yet.
                </h5>

                <p class="text-muted">
                    Add your first child to create a savings account.
                </p>

                <a
                    href="create_child.php"
                    class="btn btn-primary"
                >
                    Add Child
                </a>

            </div>


        <?php else: ?>


            <!-- Accounts Table -->

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">

                        <tr>

                            <th>
                                Child
                            </th>

                            <th>
                                Account Number
                            </th>

                            <th>
                                Balance
                            </th>

                            <th>
                                Status
                            </th>

                            <th class="text-end">
                                Actions
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        <?php foreach ($children as $child): ?>

                            <tr>


                                <!-- Child -->

                                <td>

                                    <div class="fw-semibold">

                                        <?php
                                        echo htmlspecialchars(
                                            $child["child_name"]
                                        );
                                        ?>

                                    </div>

                                    <small class="text-muted">

                                        <?php
                                        echo htmlspecialchars(
                                            $child["child_email"]
                                        );
                                        ?>

                                    </small>

                                </td>


                                <!-- Account Number -->

                                <td>

                                    <?php if (
                                        !empty(
                                            $child["account_number"]
                                        )
                                    ): ?>

                                        <span class="font-monospace">

                                            <?php
                                            echo htmlspecialchars(
                                                $child["account_number"]
                                            );
                                            ?>

                                        </span>

                                    <?php else: ?>

                                        <span class="text-muted">
                                            No account
                                        </span>

                                    <?php endif; ?>

                                </td>


                                <!-- Balance -->

                                <td>

                                    <?php if (
                                        $child["balance"] !== null
                                    ): ?>

                                        <strong>

                                            <?php
                                            echo number_format(
                                                (float)
                                                $child["balance"],
                                                2
                                            );
                                            ?>

                                        </strong>

                                    <?php else: ?>

                                        <span class="text-muted">
                                            0.00
                                        </span>

                                    <?php endif; ?>

                                </td>


                                <!-- Status -->

                                <td>

                                    <?php if (
                                        $child["status"]
                                        === "active"
                                    ): ?>

                                        <span class="badge text-bg-success">
                                            Active
                                        </span>

                                    <?php elseif (
                                        $child["status"]
                                        === "inactive"
                                    ): ?>

                                        <span class="badge text-bg-secondary">
                                            Inactive
                                        </span>

                                    <?php else: ?>

                                        <span class="badge text-bg-secondary">
                                            No Account
                                        </span>

                                    <?php endif; ?>

                                </td>


                                <!-- Actions -->

                                <td class="text-end">

                                    <?php if (
                                        !empty(
                                            $child["account_id"]
                                        )
                                    ): ?>

                                        <div class="btn-group">

                                            <a
                                                href="deposit.php?account_id=<?php echo (int) $child["account_id"]; ?>"
                                                class="btn btn-sm btn-success"
                                            >
                                                Deposit
                                            </a>


                                            <a
                                                href="withdraw.php?account_id=<?php echo (int) $child["account_id"]; ?>"
                                                class="btn btn-sm btn-warning"
                                            >
                                                Withdraw
                                            </a>


                                            <a
                                                href="transactions.php?account_id=<?php echo (int) $child["account_id"]; ?>"
                                                class="btn btn-sm btn-outline-primary"
                                            >
                                                History
                                            </a>

                                        </div>

                                    <?php else: ?>

                                        <span class="text-muted">
                                            No account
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
