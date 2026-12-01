<?php

require_once "../config/db.php";

$message = "";
$message_type = "";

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

    } elseif (strlen($password) < 8) {

        $message = "Password must contain at least 8 characters.";
        $message_type = "danger";

    } else {

        // Check whether email already exists.
        $check_sql = "SELECT id FROM customer WHERE email = ? LIMIT 1";

        $check_stmt = mysqli_prepare($conn, $check_sql);

        if (!$check_stmt) {

            $message = "Unable to process the request. Please try again.";
            $message_type = "danger";

        } else {

            mysqli_stmt_bind_param($check_stmt, "s", $email);
            mysqli_stmt_execute($check_stmt);

            $check_result = mysqli_stmt_get_result($check_stmt);

            if ($check_result && mysqli_num_rows($check_result) > 0) {

                $message = "This email address is already registered.";
                $message_type = "danger";

            } else {

                // Securely hash the password.
                $hashed_password = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                if ($hashed_password === false) {

                    $message = "Unable to secure the password. Please try again.";
                    $message_type = "danger";

                } else {

                    // Insert customer using a prepared statement.
                    $sql = "INSERT INTO customer
                            (name, contact, email, address, password)
                            VALUES (?, ?, ?, ?, ?)";

                    $stmt = mysqli_prepare($conn, $sql);

                    if (!$stmt) {

                        $message = "Unable to add customer. Please try again.";
                        $message_type = "danger";

                    } else {

                        mysqli_stmt_bind_param(
                            $stmt,
                            "sssss",
                            $name,
                            $contact,
                            $email,
                            $address,
                            $hashed_password
                        );

                        if (mysqli_stmt_execute($stmt)) {

                            mysqli_stmt_close($stmt);
                            mysqli_stmt_close($check_stmt);

                            header("Location: index.php");
                            exit;

                        } else {

                            $message = "Unable to add customer. Please try again.";
                            $message_type = "danger";

                        }

                        mysqli_stmt_close($stmt);
                    }
                }
            }

            mysqli_stmt_close($check_stmt);
        }
    }
}

include "../includes/header.php";

?>

<div class="container-fluid">

    <h2 class="mb-4">Add Customer</h2>

    <?php if ($message !== "") { ?>

        <div class="alert alert-<?php
            echo htmlspecialchars($message_type, ENT_QUOTES, 'UTF-8');
        ?>">

            <?php
            echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
            ?>

        </div>

    <?php } ?>

    <form method="post" action="" autocomplete="off">

        <div class="mb-3">

            <label for="name" class="form-label">
                Customer Name
            </label>

            <input
                type="text"
                id="name"
                name="name"
                class="form-control"
                maxlength="100"
                value="<?php echo htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                required
            >

        </div>

        <div class="mb-3">

            <label for="contact" class="form-label">
                Customer Contact
            </label>

            <input
                type="text"
                id="contact"
                name="contact"
                class="form-control"
                maxlength="20"
                value="<?php echo htmlspecialchars($_POST['contact'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                required
            >

        </div>

        <div class="mb-3">

            <label for="email" class="form-label">
                Customer Email
            </label>

            <input
                type="email"
                id="email"
                name="email"
                class="form-control"
                maxlength="255"
                autocomplete="off"
                autocapitalize="none"
                value="<?php echo htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                required
            >

        </div>

        <div class="mb-3">

            <label for="address" class="form-label">
                Customer Address
            </label>

            <input
                type="text"
                id="address"
                name="address"
                class="form-control"
                maxlength="255"
                value="<?php echo htmlspecialchars($_POST['address'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                required
            >

        </div>

        <div class="mb-3">

            <label for="password" class="form-label">
                Customer Password
            </label>

            <input
                type="password"
                id="password"
                name="password"
                class="form-control"
                minlength="8"
                autocomplete="new-password"
                required
            >

            <small class="text-muted">
                Password must contain at least 8 characters.
            </small>

        </div>

        <button
            type="submit"
            name="save"
            class="btn btn-success">

            Save

        </button>

        <a
            href="index.php"
            class="btn btn-secondary">

            Back

        </a>

    </form>

</div>

<?php

include "../includes/footer.php";

?>