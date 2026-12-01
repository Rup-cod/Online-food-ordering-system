<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Current page name
$currentPage = basename($_SERVER['PHP_SELF']);

// Check login and register pages
$isLoginOrRegister = in_array(
    $currentPage,
    ['login.php', 'register.php']
);

// Check whether customer is logged in
$isLoggedIn = isset($_SESSION['customer_id']);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Online Food Ordering System</title>

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Existing Common CSS -->
    <link
        rel="stylesheet"
        href="/onlinefood/assets/css/style.css">

    <!-- New User Side CSS -->
    <link
        rel="stylesheet"
        href="/onlinefood/assets/css/user-style.css">

</head>

<body class="user-site">

<!-- ================= NAVBAR START ================= -->

<nav class="navbar navbar-expand-lg navbar-dark user-navbar">

    <div class="container">

        <!-- Website Logo / Name -->

        <a class="navbar-brand user-brand"
           href="/onlinefood/user/index.php">

            <span class="brand-icon">🍽️</span>

            <span>Online Food</span>

        </a>

        <!-- Mobile Menu Button -->

        <button class="navbar-toggler user-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#userNavbar"
                aria-controls="userNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>

        </button>

        <!-- Navbar Links -->

        <div class="collapse navbar-collapse"
             id="userNavbar">

            <ul class="navbar-nav ms-auto user-nav-links">

                <!-- Home -->

                <li class="nav-item">

                    <a class="nav-link user-nav-link
                        <?php echo ($currentPage === 'index.php') ? 'active' : ''; ?>"
                       href="/onlinefood/user/index.php">

                        Home

                    </a>

                </li>

                <!-- Products -->

                <li class="nav-item">

                    <a class="nav-link user-nav-link
                        <?php echo ($currentPage === 'products.php') ? 'active' : ''; ?>"
                       href="/onlinefood/user/products.php">

                        Products

                    </a>

                </li>

                <!-- Restaurants -->

                <li class="nav-item">

                    <a class="nav-link user-nav-link
                        <?php echo ($currentPage === 'restaurants.php') ? 'active' : ''; ?>"
                       href="/onlinefood/user/restaurants.php">

                        Restaurants

                    </a>

                </li>

                <?php if ($isLoggedIn) { ?>

                    <!-- My Orders -->

                    <li class="nav-item">

                        <a class="nav-link user-nav-link
                            <?php echo ($currentPage === 'my_orders.php') ? 'active' : ''; ?>"
                           href="/onlinefood/user/my_orders.php">

                            My Orders

                        </a>

                    </li>

                    <!-- Logout -->

                    <li class="nav-item">

                        <a class="nav-link user-logout"
                           href="/onlinefood/user/logout.php">

                            Logout

                        </a>

                    </li>

                <?php } else { ?>

                    <!-- Register -->

                    <li class="nav-item">

                        <a class="nav-link user-nav-link
                            <?php echo ($currentPage === 'register.php') ? 'active' : ''; ?>"
                           href="/onlinefood/user/register.php">

                            Register

                        </a>

                    </li>

                    <!-- Login -->

                    <li class="nav-item">

                        <a class="nav-link user-login
                            <?php echo ($currentPage === 'login.php') ? 'active' : ''; ?>"
                           href="/onlinefood/user/login.php">

                            Login

                        </a>

                    </li>

                <?php } ?>

            </ul>

        </div>

    </div>

</nav>

<!-- ================= NAVBAR END ================= -->


<!-- Bootstrap JavaScript -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>