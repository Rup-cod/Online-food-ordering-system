<?php

require_once "../config/db.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = "";

// Correct Image Folder Path
$upload_dir = __DIR__ . "/../assets/images/";

// Create Folder if not exists
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

// ADD RESTAURANT
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $address = trim($_POST["address"] ?? "");

    $image = "";
    $destination = "";

    // Validation
    if ($name === "") {
        $error = "Please enter restaurant name.";

    } elseif ($phone === "") {
        $error = "Please enter phone number.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter valid email address.";

    } elseif ($address === "") {
        $error = "Please enter restaurant address.";

    } elseif (
        !isset($_FILES["image"]) ||
        $_FILES["image"]["error"] === UPLOAD_ERR_NO_FILE
    ) {
        $error = "Please select restaurant image.";
    }

    // Image Upload
    if ($error === "") {

        if ($_FILES["image"]["error"] !== UPLOAD_ERR_OK) {

            $error = "Image upload failed.";

        } else {

            $tmp_name = $_FILES["image"]["tmp_name"];

            $image_info = getimagesize($tmp_name);

            $allowed_types = [
                "image/jpeg" => "jpg",
                "image/png" => "png",
                "image/webp" => "webp"
            ];

            if ($image_info === false) {

                $error = "Invalid image file.";

            } elseif (!isset($allowed_types[$image_info["mime"]])) {

                $error = "Only JPG, PNG and WEBP images allowed.";

            } elseif ($_FILES["image"]["size"] > 5 * 1024 * 1024) {

                $error = "Image size must be below 5 MB.";

            } else {

                $extension = $allowed_types[$image_info["mime"]];

                $new_image = "restaurant_" .
                    bin2hex(random_bytes(8)) . "." . $extension;

                $destination = $upload_dir . $new_image;

                if (move_uploaded_file($tmp_name, $destination)) {

                    // Save only image filename
                    $image = $new_image;

                } else {

                    $error = "Unable to upload image.";

                }
            }
        }
    }

    // Insert Database
    if ($error === "") {

        $sql = "INSERT INTO restaurants
                (name, phone, email, address, image)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "sssss",
                $name,
                $phone,
                $email,
                $address,
                $image
            );

            if (mysqli_stmt_execute($stmt)) {

                mysqli_stmt_close($stmt);

                $_SESSION["success"] =
                    "Restaurant Added Successfully!";

                header("Location: index.php");
                exit;

            } else {

                $error = "Database Error: " .
                    mysqli_stmt_error($stmt);

                mysqli_stmt_close($stmt);
            }

        } else {

            $error = "Database Connection Error.";
        }

        // Remove image if insert fails
        if (
            $error !== "" &&
            $destination !== "" &&
            file_exists($destination)
        ) {
            unlink($destination);
        }
    }
}

include "../includes/header.php";

?>

<div class="col-md-9 col-lg-10">

    <div class="card mt-3">

        <div class="card-header">
            <h3 class="mb-0">Add Restaurant</h3>
        </div>

        <div class="card-body">

            <?php if ($error !== "") { ?>

                <div class="alert alert-danger">
                    <?= htmlspecialchars($error) ?>
                </div>

            <?php } ?>

            <form method="POST" enctype="multipart/form-data">

                <div class="mb-3">

                    <label class="form-label">
                        Restaurant Name
                    </label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="<?= htmlspecialchars($_POST["name"] ?? "") ?>"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label">Phone</label>

                    <input
                        type="text"
                        name="phone"
                        class="form-control"
                        value="<?= htmlspecialchars($_POST["phone"] ?? "") ?>"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label">Email</label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        value="<?= htmlspecialchars($_POST["email"] ?? "") ?>"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label">Address</label>

                    <textarea
                        name="address"
                        class="form-control"
                        rows="4"
                        required><?= htmlspecialchars($_POST["address"] ?? "") ?></textarea>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Restaurant Image
                    </label>

                    <input
                        type="file"
                        name="image"
                        class="form-control"
                        accept=".jpg,.jpeg,.png,.webp"
                        required>

                    <small class="text-muted">
                        JPG, PNG, WEBP | Maximum 5 MB
                    </small>

                </div>

                <button type="submit" class="btn btn-success">
                    Add Restaurant
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Back
                </a>

            </form>

        </div>

    </div>

</div>

</div>
</div>

<?php include "../includes/footer.php"; ?>