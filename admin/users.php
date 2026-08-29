```php
<?php

session_start();

require_once "../config/database.php";


// Check login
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


// Get all users
$stmt = $conn->prepare(
    "SELECT
        id,
        name,
        email,
        role,
        created_at
     FROM users
     ORDER BY id DESC"
);

$stmt->execute();

$result = $stmt->get_result();

$users = [];

while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}

$stmt->close();


$page_title = "User Management";

require_once "../includes/header.php";

?>


<!-- Page Header -->

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h1 class="fw-bold mb-1">
            User Management
        </h1>

        <p class="text-muted mb-0">
            View all users registered in the system.
        </p>

    </div>


    <a
        href="dashboard.php"
        class="btn btn-outline-primary"
    >
        Back to Dashboard
    </a>

</div>


<!-- Users Table -->

<div class="card border-0 shadow-sm">

    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <h4 class="fw-bold mb-0">
                Registered Users
            </h4>

            <span class="badge text-bg-primary">

                <?php
                echo count($users);
                ?>

                <?php
                echo count($users) === 1
                    ? " User"
                    : " Users";
                ?>

            </span>

        </div>


        <?php if (empty($users)): ?>

            <div class="text-center py-5">

                <h5>
                    No users found.
                </h5>

                <p class="text-muted">
                    Registered users will appear here.
                </p>

            </div>


        <?php else: ?>


            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">

                        <tr>

                            <th>
                                ID
                            </th>

                            <th>
                                Name
                            </th>

                            <th>
                                Email
                            </th>

                            <th>
                                Role
                            </th>

                            <th>
                                Registered
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        <?php foreach (
                            $users
                            as $user
                        ): ?>

                            <tr>


                                <!-- ID -->

                                <td>

                                    <?php
                                    echo (int) $user["id"];
                                    ?>

                                </td>


                                <!-- Name -->

                                <td>

                                    <strong>

                                        <?php
                                        echo htmlspecialchars(
                                            $user["name"]
                                        );
                                        ?>

                                    </strong>

                                </td>


                                <!-- Email -->

                                <td>

                                    <?php
                                    echo htmlspecialchars(
                                        $user["email"]
                                    );
                                    ?>

                                </td>


                                <!-- Role -->

                                <td>

                                    <?php if (
                                        $user["role"]
                                        === "admin"
                                    ): ?>

                                        <span class="badge text-bg-danger">
                                            Admin
                                        </span>

                                    <?php elseif (
                                        $user["role"]
                                        === "guardian"
                                    ): ?>

                                        <span class="badge text-bg-primary">
                                            Guardian
                                        </span>

                                    <?php else: ?>

                                        <span class="badge text-bg-info">
                                            Child
                                        </span>

                                    <?php endif; ?>

                                </td>


                                <!-- Registration Date -->

                                <td>

                                    <?php

                                    if (
                                        !empty(
                                            $user["created_at"]
                                        )
                                    ) {

                                        echo date(
                                            "M d, Y",
                                            strtotime(
                                                $user["created_at"]
                                            )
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

            </div>

        <?php endif; ?>

    </div>

</div>


<?php require_once "../includes/footer.php"; ?>
```