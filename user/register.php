<?p<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../config/db.php";

/** @var mysqli $conn */

$message = "";
$message_type = "";

$name = "";
$contact = "";
$email = "";
$address = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $contact = trim($_POST["contact"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $password = $_POST["password"] ?? "";

    if (
        $name === "" ||
        $contact === "" ||
        $email === "" ||
        $address === "" ||
        $password === ""
    ) {
        $message = "Please fill in all fields.";
        $message_type = "danger";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
        $message_type = "danger";

    } elseif (strlen($password) < 6) {
        $message = "Password must contain at least 6 characters.";
        $message_type = "danger";

    } else {

        // Check whether email already exists
        $check_sql = "SELECT id FROM customer WHERE email = ?";
        $check_stmt = mysqli_prepare($conn, $check_sql);

        if (!$check_stmt) {
            $message = "Unable to process registration. Please try again.";
            $message_type = "danger";

        } else {

            mysqli_stmt_bind_param($check_stmt, "s", $email);
            mysqli_stmt_execute($check_stmt);

            $check_result = mysqli_stmt_get_result($check_stmt);

            if (mysqli_num_rows($check_result) > 0) {

                $message = "This email is already registered. Please login.";
                $message_type = "danger";

            } else {

                // Securely hash the password
                $hashed_password = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                // Insert customer details
                $insert_sql = "INSERT INTO customer
                    (name, contact, email, address, password)
                    VALUES (?, ?, ?, ?, ?)";

                $insert_stmt = mysqli_prepare($conn, $insert_sql);

                if (!$insert_stmt) {

                    $message = "Registration failed. Please try again.";
                    $message_type = "danger";

                } else {

                    mysqli_stmt_bind_param(
                        $insert_stmt,
                        "sssss",
                        $name,
                        $contact,
                        $email,
                        $address,
                        $hashed_password
                    );

                    if (mysqli_stmt_execute($insert_stmt)) {

                        $message = "Registration successful! You can now login.";
                        $message_type = "success";

                        // Clear form after successful registration
                        $name = "";
                        $contact = "";
                        $email = "";
                        $address = "";

                    } else {

                        $message = "Registration failed. Please try again.";
                        $message_type = "danger";
                    }

                    mysqli_stmt_close($insert_stmt);
                }
            }

            mysqli_stmt_close($check_stmt);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register | Online Food</title>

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

        .register-banner {
            background: linear-gradient(135deg, #6f1d1b, #c44536);
            color: white;
            text-align: center;
            padding: 38px 15px;
        }

        .register-banner h1 {
            font-size: 34px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .register-banner p {
            margin-bottom: 0;
            color: #fff0e8;
        }

        .register-section {
            padding: 40px 15px 55px;
        }

        .register-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 35px rgba(80, 35, 20, 0.12);
            background: white;
        }

        .register-card-header {
            background: #fff0e4;
            text-align: center;
            padding: 25px 20px;
            border-bottom: 1px solid #f3dfd0;
        }

        .register-card-header h2 {
            font-size: 27px;
            font-weight: 800;
            color: #702820;
            margin-bottom: 7px;
        }

        .register-card-header p {
            color: #777;
            margin-bottom: 0;
        }

        .register-card-body {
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

        textarea.form-control {
            resize: vertical;
        }

        .register-button {
            background: linear-gradient(135deg, #a52a2a, #d94b38);
            border: none;
            border-radius: 10px;
            padding: 13px;
            color: white;
            font-size: 17px;
            font-weight: 800;
            transition: 0.3s;
        }

        .register-button:hover {
            background: #7f1d1d;
            color: white;
            transform: translateY(-2px);
        }

        .login-text {
            text-align: center;
            margin-top: 22px;
            color: #666;
        }

        .login-text a {
            color: #b52e27;
            font-weight: 800;
            text-decoration: none;
        }

        .login-text a:hover {
            text-decoration: underline;
        }

        .register-footer {
            background: #281714;
            color: white;
            text-align: center;
            padding: 18px 10px;
        }

        .register-footer p {
            margin: 0;
        }

        @media (max-width: 576px) {
            .register-banner h1 {
                font-size: 27px;
            }

            .register-card-body {
                padding: 22px 18px;
            }

            .register-card-header h2 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

<!-- Navbar -->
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
                    <a class="nav-link active" href="register.php">Register</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="login.php">Login</a>
                </li>

            </ul>
        </div>
    </div>
</nav>

<!-- Banner -->
<section class="register-banner">
    <div class="container">
        <h1>Join Online Food Today!</h1>
        <p>Create your account and enjoy your favourite food.</p>
    </div>
</section>

<!-- Registration Form -->
<section class="register-section">
    <div class="container">

        <div class="row justify-content-center">

            <div class="col-lg-6 col-md-8">

                <div class="card register-card">

                    <div class="register-card-header">
                        <h2>🍽️ Create Your Account</h2>
                        <p>Enter your details to register.</p>
                    </div>

                    <div class="register-card-body">

                        <?php if ($message !== "") { ?>

                            <div
                                class="alert alert-<?php echo htmlspecialchars($message_type); ?>"
                                role="alert">

                                <?php echo htmlspecialchars($message); ?>

                                <?php if ($message_type === "success") { ?>
                                    <div class="mt-2">
                                        <a href="login.php" class="alert-link">
                                            Login to your account
                                        </a>
                                    </div>
                                <?php } ?>

                            </div>

                        <?php } ?>

                        <form method="POST" action="register.php">

                            <div class="mb-3">
                                <label class="form-label">Full Name</label>

                                <input
                                    type="text"
                                    name="name"
                                    class="form-control"
                                    placeholder="Enter your full name"
                                    value="<?php echo htmlspecialchars($name); ?>"
                                    maxlength="100"
                                    autocomplete="name"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Contact Number</label>

                                <input
                                    type="tel"
                                    name="contact"
                                    class="form-control"
                                    placeholder="Enter your contact number"
                                    value="<?php echo htmlspecialchars($contact); ?>"
                                    maxlength="20"
                                    autocomplete="tel"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email Address</label>

                                <input
                                    type="email"
                                    name="email"
                                    class="form-control"
                                    placeholder="Enter your email address"
                                    value="<?php echo htmlspecialchars($email); ?>"
                                    maxlength="150"
                                    autocomplete="email"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Delivery Address</label>

                                <textarea
                                    name="address"
                                    class="form-control"
                                    rows="3"
                                    placeholder="Enter your complete address"
                                    maxlength="500"
                                    autocomplete="street-address"
                                    required><?php echo htmlspecialchars($address); ?></textarea>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Create Password</label>

                                <input
                                    type="password"
                                    name="password"
                                    class="form-control"
                                    placeholder="Create a password (minimum 6 characters)"
                                    minlength="6"
                                    autocomplete="new-password"
                                    required>
                            </div>

                            <button
                                type="submit"
                                class="btn register-button w-100">

                                Create Account

                            </button>

                        </form>

                        <div class="login-text">
                            Already have an account?
                            <a href="login.php">Login here</a>
                        </div>

                    </div>
                </div>

            </div>

        </div>
    </div>
</section>

<!-- Footer -->
<footer class="register-footer">
    <p>© 2026 Online Food Ordering System | All Rights Reserved</p>
</footer>

