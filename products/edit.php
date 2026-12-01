<?php

require_once "../config/db.php";

$error = "";

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

if ($id <= 0) {
    die("Invalid Product ID!");
}

$imageFolder = __DIR__ . "/../assets/images/";

if (!is_dir($imageFolder)) {
    mkdir($imageFolder, 0775, true);
}

// Get Product
$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM products WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$product) {
    die("Product Not Found!");
}

// Get Categories
$categories = mysqli_query(
    $conn,
    "SELECT * FROM categories ORDER BY name ASC"
);

// Get Restaurants
$restaurants = mysqli_query(
    $conn,
    "SELECT * FROM restaurants ORDER BY name ASC"
);

$qualities = [
    "Good",
    "Fresh",
    "Premium",
    "Excellent",
    "High Quality"
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");
    $category_id = (int)($_POST["category_id"] ?? 0);
    $restaurants_id = (int)($_POST["restaurants_id"] ?? 0);
    $price = (float)($_POST["price"] ?? 0);
    $stock = (int)($_POST["stock"] ?? 0);
    $description = trim($_POST["description"] ?? "");
    $quality = trim($_POST["quality"] ?? "");
    $manufacture_date = $_POST["manufacture_date"] ?? "";
    $expired_date = $_POST["expired_date"] ?? "";

    $imageName = basename(
        str_replace("\\", "/", $product["image"] ?? "")
    );

    if (
        $name == "" ||
        $category_id <= 0 ||
        $restaurants_id <= 0 ||
        $price <= 0 ||
        $stock < 0 ||
        !in_array($quality, $qualities, true)
    ) {
        $error = "Please fill all required fields correctly.";
    }

    elseif ($manufacture_date == "" || $expired_date == "") {
        $error = "Please enter both dates.";
    }

    elseif (strtotime($expired_date) < strtotime($manufacture_date)) {
        $error = "Expiry date cannot be before manufacture date.";
    }

    else {

        $newImageUploaded = false;
        $newImagePath = "";

        // New Image Upload (Optional)
        if (
            isset($_FILES["image"]) &&
            $_FILES["image"]["error"] != UPLOAD_ERR_NO_FILE
        ) {

            if ($_FILES["image"]["error"] != UPLOAD_ERR_OK) {
                $error = "Image upload error.";
            }

            else {

                $tmpName = $_FILES["image"]["tmp_name"];
                $fileSize = $_FILES["image"]["size"];

                $extension = strtolower(
                    pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION)
                );

                $allowedExtensions = [
                    "jpg",
                    "jpeg",
                    "png",
                    "webp",
                    "gif"
                ];

                $imageInfo = getimagesize($tmpName);

                if (
                    !in_array($extension, $allowedExtensions, true) ||
                    $imageInfo === false
                ) {
                    $error = "Please select a valid image.";
                }

                elseif ($fileSize > 5 * 1024 * 1024) {
                    $error = "Image size must be less than 5 MB.";
                }

                else {

                    $newImageName = "product_" .
                        bin2hex(random_bytes(8)) .
                        "." . $extension;

                    $newImagePath = $imageFolder . $newImageName;

                    if (move_uploaded_file($tmpName, $newImagePath)) {
                        $imageName = $newImageName;
                        $newImageUploaded = true;
                    } else {
                        $error = "Image upload failed.";
                    }
                }
            }
        }

        // Update Product
        if ($error == "") {

            $update = mysqli_prepare(
                $conn,
                "UPDATE products SET
                    name = ?,
                    category_id = ?,
                    price = ?,
                    stock = ?,
                    description = ?,
                    quality = ?,
                    manufacture_date = ?,
                    expired_date = ?,
                    image = ?,
                    restaurants_id = ?
                WHERE id = ?"
            );

            if (!$update) {
                $error = mysqli_error($conn);
            } else {

                mysqli_stmt_bind_param(
                    $update,
                    "sidisssssii",
                    $name,
                    $category_id,
                    $price,
                    $stock,
                    $description,
                    $quality,
                    $manufacture_date,
                    $expired_date,
                    $imageName,
                    $restaurants_id,
                    $id
                );

                if (mysqli_stmt_execute($update)) {

                    mysqli_stmt_close($update);

                    // Delete old image only after successful update
                    if (
                        $newImageUploaded &&
                        !empty($product["image"])
                    ) {
                        $oldImage = basename(
                            str_replace("\\", "/", $product["image"])
                        );

                        $oldImagePath = $imageFolder . $oldImage;

                        if (
                            $oldImage != $imageName &&
                            is_file($oldImagePath)
                        ) {
                            unlink($oldImagePath);
                        }
                    }

                    header("Location: index.php?success=updated");
                    exit();

                } else {

                    $error = mysqli_stmt_error($update);
                    mysqli_stmt_close($update);

                    if ($newImageUploaded && is_file($newImagePath)) {
                        unlink($newImagePath);
                    }
                }
            }
        }
    }
}

include "../includes/header.php";

// Show submitted values if validation fails
function editValue($field, $product) {
    return htmlspecialchars(
        $_POST[$field] ?? $product[$field] ?? ""
    );
}

$currentImage = basename(
    str_replace("\\", "/", $product["image"] ?? "")
);

?>

<div class="container mt-4">

    <div class="card">

        <div class="card-header">
            <h3>Edit Product</h3>
        </div>

        <div class="card-body">

            <?php if ($error != "") { ?>
                <div class="alert alert-danger">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php } ?>

            <form method="POST" enctype="multipart/form-data">

                <div class="mb-3">
                    <label>Product Name</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        maxlength="150"
                        value="<?php echo editValue("name", $product); ?>"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label>Category</label>

                    <select name="category_id" class="form-select" required>
                        <option value="">Select Category</option>

                        <?php while ($cat = mysqli_fetch_assoc($categories)) { ?>
                            <option
                                value="<?php echo (int)$cat["id"]; ?>"
                                <?php echo (editValue("category_id", $product) == $cat["id"]) ? "selected" : ""; ?>
                            >
                                <?php echo htmlspecialchars($cat["name"]); ?>
                            </option>
                        <?php } ?>

                    </select>
                </div>

                <div class="mb-3">
                    <label>Restaurant</label>

                    <select name="restaurants_id" class="form-select" required>
                        <option value="">Select Restaurant</option>

                        <?php while ($restaurant = mysqli_fetch_assoc($restaurants)) { ?>
                            <option
                                value="<?php echo (int)$restaurant["id"]; ?>"
                                <?php echo (editValue("restaurants_id", $product) == $restaurant["id"]) ? "selected" : ""; ?>
                            >
                                <?php echo htmlspecialchars($restaurant["name"]); ?>
                            </option>
                        <?php } ?>

                    </select>
                </div>

                <div class="mb-3">
                    <label>Price (₹)</label>
                    <input
                        type="number"
                        name="price"
                        class="form-control"
                        step="0.01"
                        min="0.01"
                        value="<?php echo editValue("price", $product); ?>"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label>Stock</label>
                    <input
                        type="number"
                        name="stock"
                        class="form-control"
                        min="0"
                        value="<?php echo editValue("stock", $product); ?>"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label>Description</label>
                    <textarea
                        name="description"
                        class="form-control"
                        rows="3"
                        maxlength="255"
                    ><?php echo editValue("description", $product); ?></textarea>
                </div>

                <div class="mb-3">
                    <label>Quality</label>

                    <select name="quality" class="form-select" required>
                        <option value="">Select Quality</option>

                        <?php foreach ($qualities as $q) { ?>
                            <option
                                value="<?php echo htmlspecialchars($q); ?>"
                                <?php echo (editValue("quality", $product) == $q) ? "selected" : ""; ?>
                            >
                                <?php echo htmlspecialchars($q); ?>
                            </option>
                        <?php } ?>

                    </select>
                </div>

                <div class="mb-3">
                    <label>Manufacture Date</label>
                    <input
                        type="date"
                        name="manufacture_date"
                        class="form-control"
                        value="<?php echo editValue("manufacture_date", $product); ?>"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label>Expiry Date</label>
                    <input
                        type="date"
                        name="expired_date"
                        class="form-control"
                        value="<?php echo editValue("expired_date", $product); ?>"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label>Current Product Image</label><br>

                    <?php if (
                        $currentImage != "" &&
                        is_file($imageFolder . $currentImage)
                    ) { ?>

                        <img
                            src="../assets/images/<?php echo rawurlencode($currentImage); ?>"
                            width="130"
                            height="110"
                            style="object-fit:cover;border-radius:8px;"
                            alt="Current Product Image"
                        >

                    <?php } else { ?>

                        <p class="text-danger">Current image not found.</p>

                    <?php } ?>
                </div>

                <div class="mb-3">
                    <label>Choose New Image (Optional)</label>

                    <input
                        type="file"
                        name="image"
                        class="form-control"
                        accept=".jpg,.jpeg,.png,.webp,.gif"
                    >

                
                </div>

                <button type="submit" class="btn btn-primary">
                    Update Product
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>
    </div>

</div>

<?php include "../includes/footer.php"; ?>