<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../config/db.php";

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {

        $message = "Please enter your email and password.";
        $message_type = "danger";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";
        $message_type = "danger";

    } else {

        $sql = "SELECT id, name, email, password
                FROM customer
                WHERE email = ?
                LIMIT 1";

        $stmt = mysqli_prepare($conn, $sql);

        if (!$stmt) {

            $message = "Unable to process login. Please try again.";
            $message_type = "danger";

        } else {

            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);

            if ($result && mysqli_num_rows($result) === 1) {

                $customer = mysqli_fetch_assoc($result);

                if (password_verify($password, $customer["password"])) {

                    session_regenerate_id(true);

                    $_SESSION["customer_id"] = $customer["id"];
                    $_SESSION["customer_name"] = $customer["name"];
                    $_SESSION["customer_email"] = $customer["email"];

                    mysqli_stmt_close($stmt);

                    header("Location: index.php");
                    exit;

                } else {

                    $message = "Invalid email or password.";
                    $message_type = "danger";

                }

            } else {

                $message = "Invalid email or password.";
                $message_type = "danger";

            }

            mysqli_stmt_close($stmt);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Customer Login - Online Food</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <style>

        body {
            margin: 0;
            background: #fff8f2;
            font-family: Arial, sans-serif;
            color: #33221e;
        }

        .navbar {
            background: #281714;
            padding: 13px 0;
        }

        .navbar-brand {
            font-size: 25px;
            font-weight: 800;
            color: #ffb347 !important;
        }

        .navbar .nav-link {
            color: white !important;
            font-weight: 600;
            margin-left: 10px;
        }

        .navbar .nav-link:hover,
        .navbar .nav-link.active {
            color: #ffb347 !important;
        }

        .login-banner {
            background: linear-gradient(135deg, #6f1d1b, #c44536);
            color: white;
            text-align: center;
            padding: 38px 15px;
        }

        .login-banner h1 {
            font-size: 34px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .login-banner p {
            margin-bottom: 0;
            color: #fff0e8;
        }

        .login-section {
            padding: 45px 15px 60px;
        }

        .login-card {
            background: white;
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 35px rgba(80, 35, 20, 0.12);
        }

        .login-card-header {
            background: #fff0e4;
            text-align: center;
            padding: 27px 20px;
            border-bottom: 1px solid #f3dfd0;
        }

        .login-icon {
            font-size: 43px;
            margin-bottom: 8px;
        }

        .login-card-header h2 {
            font-size: 27px;
            font-weight: 800;
            color: #702820;
            margin-bottom: 7px;
        }

        .login-card-header p {
            color: #777;
            margin-bottom: 0;
        }

        .login-card-body {
            padding: 30px;
        }

        .form-label {
            font-weight: 700;
            color: #43302a;
            margin-bottom: 8px;
        }

        .form-control {
            border: 1px solid #e4d5cb;
            border-radius: 10px;
            padding: 12px 14px;
            background: #fffdfb;
        }

        .form-control:focus {
            border-color: #c44536;
            box-shadow: 0 0 0 0.2rem rgba(196, 69, 54, 0.13);
        }

        .password-wrapper {
            position: relative;
            width: 100%;
        }

        .password-wrapper .form-control {
            width: 100%;
            padding-right: 75px;
        }

        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #a52a2a;
            font-weight: 700;
            cursor: pointer;
            padding: 8px;
            z-index: 2;
        }

        .toggle-password:hover {
            color: #6f1d1b;
        }

        .forgot-password {
            color: #b52e27;
            font-weight: 700;
            text-decoration: none;
        }

        .forgot-password:hover {
            color: #6f1d1b;
            text-decoration: underline;
        }

        .login-button {
            background: linear-gradient(135deg, #a52a2a, #d94b38);
            border: none;
            border-radius: 10px;
            padding: 13px;
            color: white;
            font-size: 17px;
            font-weight: 800;
            transition: 0.3s;
        }

        .login-button:hover {
            background: #7f1d1d;
            color: white;
        }

        .register-text {
            text-align: center;
            margin-top: 23px;
            color: #666;
        }

        .register-text a {
            color: #b52e27;
            font-weight: 800;
            text-decoration: none;
        }

        .register-text a:hover {
            text-decoration: underline;
        }

        .login-footer {
            background: #281714;
            color: white;
            text-align: center;
            padding: 18px 10px;
        }

        .login-footer p {
            margin: 0;
        }

        @media (max-width: 576px) {

            .login-banner h1 {
                font-size: 27px;
            }

            .login-card-body {
                padding: 22px 18px;
            }

            .login-card-header h2 {
                font-size: 23px;
            }

        }

    </style>

</head>

<body>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg navbar-dark">

    <div class="container">

        <a class="navbar-brand" href="index.php">
            🍔 Online Food
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarMenu"
            aria-controls="navbarMenu"
            aria-expanded="false"
            aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="products.php">Products</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="restaurants.php">Restaurants</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="register.php">Register</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link active" href="login.php">Login</a>
                </li>

            </ul>

        </div>

    </div>

</nav>

<!-- BANNER -->

<section class="login-banner">

    <div class="container">

        <h1>Welcome Back!</h1>

        <p>Login to order your favourite food.</p>

    </div>

</section>

<!-- LOGIN FORM -->

<section class="login-section">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-lg-5 col-md-7">

                <div class="card login-card">

                    <div class="login-card-header">

                        <div class="login-icon">🍽️</div>

                        <h2>Customer Login</h2>

                        <p>Enter your account details below.</p>

                    </div>

                    <div class="login-card-body">

                        <?php if ($message !== "") { ?>

                            <div class="alert alert-<?php echo htmlspecialchars($message_type, ENT_QUOTES, 'UTF-8'); ?>">

                                <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>

                            </div>

                        <?php } ?>

                        <form
                            method="POST"
                            action="login.php"
                            autocomplete="off">

                            <div class="mb-4">

                                <label class="form-label" for="loginEmail">
                                    Email Address
                                </label>

                                <input
                                    type="email"
                                    id="loginEmail"
                                    name="email"
                                    class="form-control"
                                    placeholder="Enter your email"
                                    value=""
                                    autocomplete="off"
                                    autocapitalize="none"
                                    spellcheck="false"
                                    required>

                            </div>

                            <div class="mb-2">

                                <label class="form-label" for="loginPassword">
                                    Password
                                </label>

                                <div class="password-wrapper">

                                    <input
                                        type="password"
                                        id="loginPassword"
                                        name="password"
                                        class="form-control"
                                        placeholder="Enter your password"
                                        value=""
                                        autocomplete="new-password"
                                        required>

                                    <button
                                        type="button"
                                        class="toggle-password"
                                        id="togglePassword"
                                        aria-pressed="false">

                                        Show

                                    </button>

                                </div>

                            </div>

                            <!-- FORGOT PASSWORD LINK -->

                            <div class="text-end mb-4">

                                <a
                                    href="forget_password.php"
                                    class="forgot-password">

                                    Forgot Password?

                                </a>

                            </div>

                            <button
                                type="submit"
                                class="btn login-button w-100">

                                Login to Your Account

                            </button>

                        </form>

                        <div class="register-text">

                            Don't have an account?

                            <a href="register.php">Register here</a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- FOOTER -->

<footer class="login-footer">

    <p>© 2026 Online Food Ordering System | All Rights Reserved</p>

</footer>

<!-- SHOW / HIDE PASSWORD -->

<script>

(function () {

    const emailInput = document.getElementById("loginEmail");
    const passwordInput = document.getElementById("loginPassword");
    const toggleButton = document.getElementById("togglePassword");

    function clearFields() {

        emailInput.value = "";
        passwordInput.value = "";

        passwordInput.type = "password";

        toggleButton.textContent = "Show";

        toggleButton.setAttribute("aria-pressed", "false");

    }

    clearFields();

    window.addEventListener("pageshow", function () {
        clearFields();
    });

    toggleButton.addEventListener("click", function () {

        if (passwordInput.type === "password") {

            passwordInput.type = "text";

            toggleButton.textContent = "Hide";

            toggleButton.setAttribute("aria-pressed", "true");

        } else {

            passwordInput.type = "password";

            toggleButton.textContent = "Show";

            toggleButton.setAttribute("aria-pressed", "false");

        }

    });

})();

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
