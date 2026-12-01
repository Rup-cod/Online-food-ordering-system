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
    $confirm_password = $_POST["confirm_password"] ?? "";

    if (
        $email === "" ||
        $password === "" ||
        $confirm_password === ""
    ) {

        $message = "Please fill in all fields.";
        $message_type = "danger";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";
        $message_type = "danger";

    } elseif (strlen($password) < 8) {

        $message = "New password must contain at least 8 characters.";
        $message_type = "danger";

    } elseif ($password !== $confirm_password) {

        $message = "New password and confirm password do not match.";
        $message_type = "danger";

    } else {

        // Check whether the customer email exists.
        $sql = "SELECT id FROM customer WHERE email = ? LIMIT 1";

        $stmt = mysqli_prepare($conn, $sql);

        if (!$stmt) {

            $message = "Something went wrong. Please try again.";
            $message_type = "danger";

        } else {

            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);

            if (!$result || mysqli_num_rows($result) !== 1) {

                $message = "No customer account found with this email.";
                $message_type = "danger";

            } else {

                $customer = mysqli_fetch_assoc($result);
                $customer_id = (int) $customer["id"];

                // Securely hash the new password.
                $hashed_password = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                if ($hashed_password === false) {

                    $message = "Unable to update password. Please try again.";
                    $message_type = "danger";

                } else {

                    // Update customer password.
                    $update_sql = "UPDATE customer SET password = ? WHERE id = ?";

                    $update_stmt = mysqli_prepare(
                        $conn,
                        $update_sql
                    );

                    if (!$update_stmt) {

                        $message = "Unable to update password. Please try again.";
                        $message_type = "danger";

                    } else {

                        mysqli_stmt_bind_param(
                            $update_stmt,
                            "si",
                            $hashed_password,
                            $customer_id
                        );

                        if (mysqli_stmt_execute($update_stmt)) {

                            mysqli_stmt_close($update_stmt);
                            mysqli_stmt_close($stmt);

                            header("Location: login.php?password_reset=success");
                            exit;

                        } else {

                            $message = "Password could not be updated. Please try again.";
                            $message_type = "danger";

                        }

                        mysqli_stmt_close($update_stmt);
                    }
                }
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

    <title>Forgot Password - Online Food</title>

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

        .forgot-box {
            max-width: 480px;
            margin: 55px auto;
            padding: 30px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 8px 28px rgba(80, 35, 20, 0.12);
        }

        .forgot-box h2 {
            color: #702820;
            font-weight: 800;
        }

        .form-label {
            font-weight: 700;
        }

        .form-control {
            padding: 12px;
            border-radius: 8px;
        }

        .forgot-button {
            background: #c44536;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: 700;
        }

        .forgot-button:hover {
            background: #7f1d1d;
            color: white;
        }

        .back-link {
            color: #a52a2a;
            text-decoration: none;
            font-weight: 700;
        }

    </style>

</head>

<body>

<div class="container">

    <div class="forgot-box">

        <h2 class="text-center mb-3">
            Forgot Password?
        </h2>

        <p class="text-center text-muted mb-4">
            Enter your registered email and choose a new password.
        </p>

        <?php if ($message !== "") { ?>

            <div class="alert alert-<?php
                echo htmlspecialchars($message_type, ENT_QUOTES, "UTF-8");
            ?>">

                <?php
                echo htmlspecialchars($message, ENT_QUOTES, "UTF-8");
                ?>

            </div>

        <?php } ?>

        <form method="POST" action="forget_password.php">

            <div class="mb-3">

                <label for="email" class="form-label">
                    Registered Email Address
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control"
                    placeholder="Enter your registered email"
                    autocomplete="email"
                    required>

            </div>

            <div class="mb-3">

                <label for="password" class="form-label">
                    New Password
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control"
                    placeholder="Enter new password"
                    minlength="8"
                    autocomplete="new-password"
                    required>

            </div>

            <div class="mb-4">

                <label for="confirm_password" class="form-label">
                    Confirm New Password
                </label>

                <input
                    type="password"
                    id="confirm_password"
                    name="confirm_password"
                    class="form-control"
                    placeholder="Re-enter new password"
                    minlength="8"
                    autocomplete="new-password"
                    required>

            </div>

            <button
                type="submit"
                class="btn forgot-button w-100">

                Change Password

            </button>

        </form>

        <div class="text-center mt-4">

            <a href="login.php" class="back-link">
                Back to Login
            </a>

        </div>

    </div>

</div>

</body>

</html>