<?php

session_start();

require_once "../config/database.php";

// Make sure the user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: ../auth/login.php");
    exit;
}

// Only guardians can access this page
if ($_SESSION["role"] !== "guardian") {
    die("Access denied.");
}

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $date_of_birth = $_POST["date_of_birth"];

    // Basic validation
    if (
        empty($name) ||
        empty($email) ||
        empty($password) ||
        empty($date_of_birth)
    ) {

        $message = "Please fill in all fields.";
        $message_type = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";
        $message_type = "error";

    } elseif (strlen($password) < 6) {

        $message = "Password must be at least 6 characters.";
        $message_type = "error";

    } else {

        // Check whether email already exists
        $stmt = $conn->prepare(
            "SELECT id FROM users WHERE email = ?"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows > 0) {

            $message = "An account with this email already exists.";
            $message_type = "error";

            $stmt->close();

        } else {

            $stmt->close();

            // Hash password
            $hashed_password = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $role = "child";

            // Start database transaction
            $conn->begin_transaction();

            try {

                // 1. Create child user
                $stmt = $conn->prepare(
                    "INSERT INTO users
                    (name, email, password, role)
                    VALUES (?, ?, ?, ?)"
                );

                $stmt->bind_param(
                    "ssss",
                    $name,
                    $email,
                    $hashed_password,
                    $role
                );

                $stmt->execute();

                $user_id = $conn->insert_id;

                $stmt->close();


                // 2. Create child record
                $guardian_id = $_SESSION["user_id"];

                $stmt = $conn->prepare(
                    "INSERT INTO children
                    (user_id, guardian_id, date_of_birth)
                    VALUES (?, ?, ?)"
                );

                $stmt->bind_param(
                    "iis",
                    $user_id,
                    $guardian_id,
                    $date_of_birth
                );

                $stmt->execute();

                $child_id = $conn->insert_id;

                $stmt->close();


                // 3. Generate account number
                $account_number = "SB" . date("Y") . str_pad(
                    $child_id,
                    6,
                    "0",
                    STR_PAD_LEFT
                );


                // 4. Create savings account
                $stmt = $conn->prepare(
                    "INSERT INTO accounts
                    (child_id, account_number, balance, status)
                    VALUES (?, ?, 0.00, 'active')"
                );

                $stmt->bind_param(
                    "is",
                    $child_id,
                    $account_number
                );

                $stmt->execute();

                $stmt->close();


                // Everything succeeded
                $conn->commit();

                $message =
                    "Child account created successfully! " .
                    "Account Number: " .
                    $account_number;

                $message_type = "success";

            } catch (Exception $e) {

                // Undo all database changes
                $conn->rollback();

                $message =
                    "Failed to create child account.";

                $message_type = "error";
            }
        }
    }
}

?>

<?php

$page_title = "Add Child";

require_once "../includes/header.php";

?>

<div class="row justify-content-center">

    <div class="col-md-8 col-lg-6">

        <div class="card border-0 shadow-sm">

            <div class="card-body p-4">

                <h2 class="fw-bold mb-2">
                    Add Child
                </h2>

                <p class="text-muted mb-4">
                    Create a savings account for your child.
                </p>


                <?php if (!empty($error)): ?>

                    <div class="alert alert-danger">

                        <?php
                        echo htmlspecialchars($error);
                        ?>

                    </div>

                <?php endif; ?>


                <form
                    method="POST"
                    action=""
                >


                    <div class="mb-3">

                        <label
                            for="name"
                            class="form-label"
                        >
                            Child's Full Name
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-control"
                            placeholder="Enter child's full name"
                            required
                        >

                    </div>


                    <div class="mb-3">

                        <label
                            for="email"
                            class="form-label"
                        >
                            Child's Email
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control"
                            placeholder="child@example.com"
                            required
                        >

                    </div>


                    <div class="mb-3">

                        <label
                            for="date_of_birth"
                            class="form-label"
                        >
                            Date of Birth
                        </label>

                        <input
                            type="date"
                            id="date_of_birth"
                            name="date_of_birth"
                            class="form-control"
                            required
                        >

                    </div>


                    <div class="mb-3">

                        <label
                            for="password"
                            class="form-label"
                        >
                            Initial Password
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control"
                            placeholder="Create a password"
                            required
                        >

                        <div class="form-text">
                            Give this password to the child so they can log in.
                        </div>

                    </div>


                    <div class="d-flex gap-2">

                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            Create Child Account
                        </button>


                        <a
                            href="dashboard.php"
                            class="btn btn-outline-secondary"
                        >
                            Cancel
                        </a>

                    </div>


                </form>

            </div>

        </div>

    </div>

</div>


<?php require_once "../includes/footer.php"; ?>