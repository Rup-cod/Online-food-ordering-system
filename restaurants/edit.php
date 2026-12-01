<?php

require_once "../config/db.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = "";
$newUploadedFile = "";

/* FETCH RESTAURANT */

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location: index.php");
    exit;
}

$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM restaurants WHERE id = ?"
);

if (!$stmt) {
    die("Database Error: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$row) {
    die("Restaurant not found!");
}

/* UPDATE RESTAURANT */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST['name'] ?? "");
    $phone = trim($_POST['phone'] ?? "");
    $email = trim($_POST['email'] ?? "");
    $address = trim($_POST['address'] ?? "");

    // Keep existing image
    $image = $row['image'] ?? "";

    if (
        $name === "" ||
        $phone === "" ||
        $email === "" ||
        $address === ""
    ) {

        $error = "Please fill all required fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } else {

        /* IMAGE UPLOAD */

        if (
            isset($_FILES['image']) &&
            $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE
        ) {

            if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {

                $error = "Image upload failed. Please try again.";

            } elseif ($_FILES['image']['size'] > 5 * 1024 * 1024) {

                $error = "Image size must be less than 5 MB.";

            } else {

                $tmpName = $_FILES['image']['tmp_name'];
                $imageInfo = getimagesize($tmpName);

                $allowedTypes = [
                    "image/jpeg" => "jpg",
                    "image/png"  => "png",
                    "image/webp" => "webp",
                    "image/gif"  => "gif"
                ];

                if ($imageInfo === false) {

                    $error = "Please select a valid image.";

                } elseif (!isset($allowedTypes[$imageInfo['mime']])) {

                    $error = "Only JPG, PNG, WEBP and GIF images are allowed.";

                } else {

                    // Correct image folder
                    $uploadDir = __DIR__ . "/../assets/images/";

                    if (!is_dir($uploadDir)) {

                        $error = "Images folder not found!";

                    } elseif (!is_writable($uploadDir)) {

                        $error = "Images folder is not writable!";

                    } else {

                        $extension = $allowedTypes[$imageInfo['mime']];

                        $fileName = "restaurant_" .
                            bin2hex(random_bytes(8)) .
                            "." . $extension;

                        $destination = $uploadDir . $fileName;

                        if (move_uploaded_file($tmpName, $destination)) {

                            // Save only filename in database
                            $image = $fileName;
                            $newUploadedFile = $destination;

                        } else {

                            $error = "Unable to upload image.";
                        }
                    }
                }
            }
        }
    }

    /* UPDATE DATABASE */

    if ($error === "") {

        $update = mysqli_prepare(
            $conn,
            "UPDATE restaurants
             SET name = ?,
                 phone = ?,
                 email = ?,
                 address = ?,
                 image = ?
             WHERE id = ?"
        );

        if (!$update) {

            $error = "Database Error: " . mysqli_error($conn);

        } else {

            mysqli_stmt_bind_param(
                $update,
                "sssssi",
                $name,
                $phone,
                $email,
                $address,
                $image,
                $id
            );

            if (mysqli_stmt_execute($update)) {

                mysqli_stmt_close($update);

                $_SESSION['success'] = "Restaurant Updated Successfully!";

                header("Location: index.php");
                exit;

            } else {

                $error = "Database Error: " . mysqli_stmt_error($update);

                mysqli_stmt_close($update);

                // Delete new image if database update fails
                if (
                    $newUploadedFile !== "" &&
                    file_exists($newUploadedFile)
                ) {
                    unlink($newUploadedFile);
                }
            }
        }
    }

    // Keep entered form values
    $row['name'] = $name;
    $row['phone'] = $phone;
    $row['email'] = $email;
    $row['address'] = $address;
    $row['image'] = $image;
}

/* CURRENT IMAGE PATH */

// Supports filename-only and old assets/images/filename values
$currentImage = trim($row['image'] ?? "");

$currentImageName = basename(
    str_replace('\\', '/', $currentImage)
);

$imagePath = __DIR__ . "/../assets/images/" . $currentImageName;

$imageUrl = "../assets/images/" . rawurlencode($currentImageName);

/* ADMIN HEADER */

include "../includes/header.php";

?>

<style>

.edit-restaurant-page {
    padding: 30px 0;
}

.edit-restaurant-card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.08);
}

.edit-restaurant-card .card-header {
    background: #ffffff;
    padding: 20px;
    border-bottom: 1px solid #eeeeee;
}

.edit-restaurant-card .card-header h3 {
    margin: 0;
    font-weight: 600;
}

.restaurant-preview {
    width: 200px;
    height: 150px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid #ddd;
    padding: 4px;
    display: block;
    margin-top: 10px;
}

.form-label {
    font-weight: 600;
}

</style>

<div class="container-fluid edit-restaurant-page">

<div class="row justify-content-center">

    <div class="col-lg-9 col-md-11">

        <div class="card edit-restaurant-card">

            <div class="card-header">

                <h3>
                    <i class="fas fa-edit"></i>
                    Edit Restaurant
                </h3>

            </div>

            <div class="card-body p-4">

                <?php if ($error !== "") { ?>

                    <div class="alert alert-danger">
                        <?php echo htmlspecialchars($error); ?>
                    </div>

                <?php } ?>


                <form method="POST" enctype="multipart/form-data">

                    <!-- RESTAURANT NAME -->

                    <div class="mb-3">

                        <label class="form-label">
                            Restaurant Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            maxlength="150"
                            value="<?php echo htmlspecialchars($row['name']); ?>"
                            required
                        >

                    </div>


                    <!-- PHONE -->

                    <div class="mb-3">

                        <label class="form-label">
                            Phone
                        </label>

                        <input
                            type="text"
                            name="phone"
                            class="form-control"
                            value="<?php echo htmlspecialchars($row['phone']); ?>"
                            required
                        >

                    </div>


                    <!-- EMAIL -->

                    <div class="mb-3">

                        <label class="form-label">
                            Email
                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="<?php echo htmlspecialchars($row['email']); ?>"
                            required
                        >

                    </div>


                    <!-- ADDRESS -->

                    <div class="mb-3">

                        <label class="form-label">
                            Address
                        </label>

                        <textarea
                            name="address"
                            class="form-control"
                            rows="3"
                            required
                        ><?php echo htmlspecialchars($row['address']); ?></textarea>

                    </div>


                    <!-- CURRENT RESTAURANT IMAGE -->

                    <div class="mb-3">

                        <label class="form-label">
                            Current Restaurant Image
                        </label>

                        <?php if (
                            !empty($currentImageName) &&
                            is_file($imagePath)
                        ) { ?>

                            <img
                                src="<?php echo htmlspecialchars($imageUrl); ?>"
                                alt="Restaurant Image"
                                class="restaurant-preview"
                            >

                        <?php } else { ?>

                            <div class="alert alert-warning mt-2">
                                Restaurant Image Not Found!
                            </div>

                            <small class="text-muted">
                                Please choose a new restaurant image.
                            </small>

                        <?php } ?>

                    </div>


                    <!-- NEW RESTAURANT IMAGE -->

                    <div class="mb-3">

                        <label class="form-label">
                            Choose New Restaurant Image
                        </label>

                        <input
                            type="file"
                            name="image"
                            class="form-control"
                            accept="image/jpeg,image/png,image/webp,image/gif"
                        >

                        <small class="text-muted">
                            JPG, PNG, WEBP, GIF — Maximum 5 MB.
                            Leave empty to keep current image.
                        </small>

                    </div>


                    <!-- BUTTONS -->

                    <button type="submit" class="btn btn-primary">

                        <i class="fas fa-save"></i>
                        Update Restaurant

                    </button>


                    <a href="index.php" class="btn btn-secondary">

                        <i class="fas fa-arrow-left"></i>
                        Back

                    </a>

                </form>

            </div>

        </div>

    </div>

</div>

</div>

<?php include "../includes/footer.php";?>