<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?php echo isset($page_title) ? $page_title : "Underage Savings Bank"; ?>
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">

    <div class="container">

        <a class="navbar-brand fw-bold" href="#">
            Underage Savings Bank
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarContent"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div
            class="collapse navbar-collapse"
            id="navbarContent"
        >

            <ul class="navbar-nav ms-auto">

                <?php if (isset($_SESSION["user_id"])): ?>

                    <?php if ($_SESSION["role"] === "admin"): ?>

                        <li class="nav-item">
                            <a
                                class="nav-link"
                                href="/underage-savings-bank/admin/dashboard.php"
                            >
                                Dashboard
                            </a>
                        </li>

                    <?php elseif ($_SESSION["role"] === "guardian"): ?>

                        <li class="nav-item">
                            <a
                                class="nav-link"
                                href="/underage-savings-bank/guardian/dashboard.php"
                            >
                                Dashboard
                            </a>
                        </li>

                    <?php elseif ($_SESSION["role"] === "child"): ?>

                        <li class="nav-item">
                            <a
                                class="nav-link"
                                href="/underage-savings-bank/child/dashboard.php"
                            >
                                Dashboard
                            </a>
                        </li>

                    <?php endif; ?>

                    <li class="nav-item">

                        <a
                            class="nav-link"
                            href="/underage-savings-bank/auth/logout.php"
                        >
                            Logout
                        </a>

                    </li>

                <?php else: ?>

                    <li class="nav-item">

                        <a
                            class="nav-link"
                            href="/underage-savings-bank/auth/login.php"
                        >
                            Login
                        </a>

                    </li>

                    <li class="nav-item">

                        <a
                            class="nav-link"
                            href="/underage-savings-bank/auth/register.php"
                        >
                            Register
                        </a>

                    </li>

                <?php endif; ?>

            </ul>

        </div>

    </div>

</nav>

<main class="container py-4">