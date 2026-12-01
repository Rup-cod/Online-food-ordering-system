<?php

require_once "../config/db.php";

$message = "";
$message_type = "";

if (!isset($_GET["id"]) || !ctype_digit($_GET["id"])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET["id"];

/* UPDATE CUSTOMER */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $contact = trim($_POST["contact"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $new_password = $_POST["password"] ?? "";

    if (
        $name === "" ||
        $contact === "" ||
        $email === "" ||
        $address === ""
    ) {

        $message = "Please fill in all required fields.";
        $message_type = "danger";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";
        $message_type = "danger";

    } elseif (
        $new_password !== "" &&
        strlen($new_password) < 8
    ) {

        $message = "New password must contain at least 8 characters.";
        $message_type = "danger";

    } else {

        /* CHECK DUPLICATE EMAIL */

        $check_sql = "SELECT id
                      FROM customer
                      WHERE email = ? AND id != ?
                      LIMIT 1";

        $check_stmt = mysqli_prepare($conn, $check_sql);

        if (!$check_stmt) {

            $message = "Unable to process the request.";
            $message_type = "danger";

        } else {

            mysqli_stmt_bind_param(
                $check_stmt,
                "si",
                $email,
                $id
            );

            mysqli_stmt_execute($check_stmt);

            $check_result = mysqli_stmt_get_result($check_stmt);

            if (
                $check_result &&
                mysqli_num_rows($check_result) > 0
            ) {

                $message = "This email is already used by another customer.";
                $message_type = "danger";

            } else {

                /* UPDATE WITH NEW PASSWORD */

                if ($new_password !== "") {

                    $hashed_password = password_hash(
                        $new_password,
                        PASSWORD_DEFAULT
                    );

                    if ($hashed_password === false) {

                        $message = "Unable to secure the new password.";
                        $message_type = "danger";

                    } else {

                        $update_sql = "UPDATE customer
                                       SET name = ?,
                                           contact = ?,
                                           email = ?,
                                           address = ?,
                                           password = ?
                                       WHERE id = ?";

                        $update_stmt = mysqli_prepare(
                            $conn,
                            $update_sql
                        );

                        if ($update_stmt) {

                            mysqli_stmt_bind_param(
                                $update_stmt,
                                "sssssi",
                                $name,
                                $contact,
                                $email,
                                $address,
                                $hashed_password,
                                $id
                            );

                            if (mysqli_stmt_execute($update_stmt)) {

                                mysqli_stmt_close($update_stmt);
                                mysqli_stmt_close($check_stmt);

                                header("Location: index.php");
                                exit;

                            } else {

                                $message = "Unable to update customer.";
                                $message_type = "danger";

                            }

                            mysqli_stmt_close($update_stmt);

                        } else {

                            $message = "Unable to prepare customer update.";
                            $message_type = "danger";

                        }
                    }

                } else {

                    /* KEEP EXISTING PASSWORD */

                    $update_sql = "UPDATE customer
                                   SET name = ?,
                                       contact = ?,
                                       email = ?,
                                       address = ?
                                   WHERE id = ?";

                    $update_stmt = mysqli_prepare(
                        $conn,
                        $update_sql
                    );

                    if ($update_stmt) {

                        mysqli_stmt_bind_param(
                            $update_stmt,
                            "ssssi",
                            $name,
                            $contact,
                            $email,
                            $address,
                            $id
                        );

                        if (mysqli_stmt_execute($update_stmt)) {

                            mysqli_stmt_close($update_stmt);
                            mysqli_stmt_close($check_stmt);

                            header("Location: index.php");
                            exit;

                        } else {

                            $message = "Unable to update customer.";
                            $message_type = "danger";

                        }

                        mysqli_stmt_close($update_stmt);

                    } else {

                        $message = "Unable to prepare customer update.";
                        $message_type = "danger";

                    }
                }
            }

            mysqli_stmt_close($check_stmt);
        }
    }
}

/* FETCH CUSTOMER DETAILS */

$select_sql = "SELECT id, name, contact, email, address
               FROM customer
               WHERE id = ?
               LIMIT 1";

$select_stmt = mysqli_prepare($conn, $select_sql);

if (!$select_stmt) {
    die("Unable to load customer details.");
}

mysqli_stmt_bind_param($select_stmt, "i", $id);
mysqli_stmt_execute($select_stmt);

$result = mysqli_stmt_get_result($select_stmt);

if (!$result || mysqli_num_rows($result) === 0) {

    mysqli_stmt_close($select_stmt);
    die("Customer not found.");

}

$row = mysqli_fetch_assoc($result);

mysqli_stmt_close($select_stmt);

include "../includes/header.php";

?>

<div class="container-fluid">

    <h2 class="mb-4">Edit Customer</h2>

    <?php if ($message !== "") { ?>

        <div class="alert alert-<?php
            echo htmlspecialchars(
                $message_type,
                ENT_QUOTES,
                'UTF-8'
            );
        ?>">

            <?php
            echo htmlspecialchars(
                $message,
                ENT_QUOTES,
                'UTF-8'
            );
            ?>

        </div>

    <?php } ?>

    <form method="post" action="edit.php?id=<?php echo $id; ?>" autocomplete="off">

        <div class="mb-3">

            <label for="name" class="form-label">
                Customer Name
            </label>

            <input
                type="text"
                id="name"
                name="name"
                class="form-control"
                value="<?php echo htmlspecialchars($row["name"], ENT_QUOTES, "UTF-8"); ?>"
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
                value="<?php echo htmlspecialchars($row["contact"], ENT_QUOTES, "UTF-8"); ?>"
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
                value="<?php echo htmlspecialchars($row["email"], ENT_QUOTES, "UTF-8"); ?>"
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
                value="<?php echo htmlspecialchars($row["address"], ENT_QUOTES, "UTF-8"); ?>"
                required
            >

        </div>

        <div class="mb-3">

            <label for="password" class="form-label">
                New Customer Password
            </label>

            <input
                type="password"
                id="password"
                name="password"
                class="form-control"
                minlength="8"
                autocomplete="new-password"
                placeholder="Leave blank to keep existing password"
            >

            <small class="text-muted">
                Leave this field blank if you do not want to change the password.
                If changing it, enter at least 8 characters.
            </small>

        </div>

        <button
            type="submit"
            name="update"
            class="btn btn-primary">

            Update Customer

        </button>

        <a
            href="index.php"
            class="btn btn-secondary">

            Back

        </a>

    </form>

</div>

