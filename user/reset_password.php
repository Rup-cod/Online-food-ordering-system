<?php

session_start();

require_once "../config/db.php";

$message = "";
$message_type = "";
$customer = null;

/* CHECK CUSTOMER LOGIN */

if (!isset($_SESSION["customer_id"])) {
    header("Location: login.php");
    exit;
}

$customer_id = (int) $_SESSION["customer_id"];

/* GET LOGGED-IN CUSTOMER */

$sql = "SELECT id, name, email, password
        FROM customer
        WHERE id = ?
        LIMIT 1";

$stmt = mysqli_prepare($conn, $sql);

if ($stmt) {

    mysqli_stmt_bind_param($stmt, "i", $customer_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) === 1) {
        $customer = mysqli_fetch_assoc($result);
    }

    mysqli_stmt_close($stmt);
}

if (!$customer) {
    session_unset();
    session_destroy();

    header("Location: login.php");
    exit;
}

/* CHANGE PASSWORD */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $current_password = $_POST["current_password"] ?? "";
    $new_password = $_POST["new_password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    if (
        $current_password === "" ||
        $new_password === "" ||
        $confirm_password === ""
    ) {

        $message = "Please fill in all fields.";
        $message_type = "danger";

    } elseif (strlen($new_password) < 8) {

        $message = "New password must contain at least 8 characters.";
        $message_type = "danger";

    } elseif ($new_password !== $confirm_password) {

        $message = "New password and confirm password do not match.";
        $message_type = "danger";

    } elseif ($current_password === $new_password) {

        $message = "New password must be different from the current password.";
        $message_type = "danger";

    } elseif (
        !password_verify(
            $current_password,
            $customer["password"]
        )
    ) {

        $message = "Current password is incorrect.";
        $message_type = "danger";

    } else {

        /* HASH NEW PASSWORD */

        $hashed_password = password_hash(
            $new_password,
            PASSWORD_DEFAULT
        );

        $update_sql = "UPDATE customer
                       SET password = ?
                       WHERE id = ?";

        $update_stmt = mysqli_prepare($conn, $update_sql);

        if ($update_stmt) {

            mysqli_stmt_bind_param(
                $update_stmt,
                "si",
                $hashed_password,
                $customer_id
            );

            if (mysqli_stmt_execute($update_stmt)) {

                $message = "Password changed successfully. You can now use your new password.";
                $message_type = "success";

                /* Update local password value */

                $customer["password"] = $hashed_password;

            } else {

                $message = "Unable to change password. Please try again.";
                $message_type = "danger";

            }

            mysqli_stmt_close($update_stmt);

        } else {

            $message = "Unable to process your request. Please try again.";
            $message_type = "danger";

        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Change Password - Online Food</title>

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

        .navbar .nav-link:hover {
            color: #ffb347 !important;
        }

        .reset-banner {
            background: linear-gradient(135deg, #6f1d1b, #c44536);
            color: white;
            text-align: center;
            padding: 38px 15px;
        }

        .reset-banner h1 {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .reset-banner p {
            margin-bottom: 0;
            color: #fff0e8;
        }

        .reset-section {
            padding: 45px 15px 60px;
        }

        .reset-card {
            background: white;
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 35px rgba(80, 35, 20, 0.12);
        }

        .reset-card-header {
            background: #fff0e4;
            text-align: center;
            padding: 27px 20px;
            border-bottom: 1px solid #f3dfd0;
        }

        .reset-icon {
            font-size: 43px;
            margin-bottom: 8px;
        }

        .reset-card-header h2 {
            font-size: 26px;
            font-weight: 800;
            color: #702820;
            margin-bottom: 7px;
        }

        .reset-card-header p {
            color: #777;
            margin-bottom: 0;
        }

        .reset-card-body {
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

        .reset-button {
            background: linear-gradient(135deg, #a52a2a, #d94b38);
            border: none;
            border-radius: 10px;
            padding: 13px;
            color: white;
            font-size: 16px;
            font-weight: 800;
        }

        .reset-button:hover {
            background: #7f1d1d;
            color: white;
        }

        .back-login {
            text-align: center;
            margin-top: 22px;
        }

        .back-login a {
            color: #b52e27;
            font-weight: 800;
            text-decoration: none;
        }

        .back-login a:hover {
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

            .reset-banner h1 {
                font-size: 27px;
            }

            .reset-card-body {
                padding: 22px 18px;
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
                    <a class="nav-link" href="login.php">Login</a>
                </li>

            </ul>

        </div>

    </div>

</nav>

<!-- BANNER -->

<section class="reset-banner">

    <div class="container">

        <h1>Change Password</h1>

        <p>Keep your Online Food account secure.</p>

    </div>

</section>

<!-- PASSWORD FORM -->

<section class="reset-section">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-lg-5 col-md-7">

                <div class="card reset-card">

                    <div class="reset-card-header">

                        <div class="reset-icon">🔐</div>

                        <h2>Set New Password</h2>

                        <p>
                            Account:
                            <?php
                            echo htmlspecialchars(
                                $customer["email"],
                                ENT_QUOTES,
                                "UTF-8"
                            );
                            ?>
                        </p>

                    </div>

                    <div class="reset-card-body">

                        <?php if ($message !== "") { ?>

                            <div class="alert alert-<?php
                                echo htmlspecialchars(
                                    $message_type,
                                    ENT_QUOTES,
                                    "UTF-8"
                                );
                            ?>">

                                <?php
                                echo htmlspecialchars(
                                    $message,
                                    ENT_QUOTES,
                                    "UTF-8"
                                );
                                ?>

                                <?php if ($message_type === "success") { ?>

                                    <br><br>

                                    <a href="index.php" class="alert-link">
                                        Back to Home
                                    </a>

                                <?php } ?>

                            </div>

                        <?php } ?>

                        <form
                            method="POST"
                            action="reset_password.php"
                            autocomplete="off">

                            <div class="mb-3">

                                <label
                                    class="form-label"
                                    for="current_password">

                                    Current Password

                                </label>

                                <input
                                    type="password"
                                    id="current_password"
                                    name="current_password"
                                    class="form-control"
                                    placeholder="Enter current password"
                                    autocomplete="current-password"
                                    required>

                            </div>

                            <div class="mb-3">

                                <label
                                    class="form-label"
                                    for="new_password">

                                    New Password

                                </label>

                                <input
                                    type="password"
                                    id="new_password"
                                    name="new_password"
                                    class="form-control"
                                    placeholder="Enter new password"
                                    minlength="8"
                                    autocomplete="new-password"
                                    required>

                                <small class="text-muted">
                                    Minimum 8 characters.
                                </small>

                            </div>

                            <div class="mb-4">

                                <label
                                    class="form-label"
                                    for="confirm_password">

                                    Confirm New Password

                                </label>

                                <input
                                    type="password"
                                    id="confirm_password"
                                    name="confirm_password"
                                    class="form-control"
                                    placeholder="Confirm new password"
                                    minlength="8"
                                    autocomplete="new-password"
                                    required>

                            </div>

                            <button
                                type="submit"
                                class="btn reset-button w-100">

                                Change Password

                            </button>

                        </form>

                        <div class="back-login">

                            <a href="index.php">
                                ← Back to Home
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- FOOTER -->

<footer class="login-footer">

    <p>
        © 2026 Online Food Ordering System | All Rights Reserved
    </p>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>