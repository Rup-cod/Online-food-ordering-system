<?php

require_once "../config/db.php";

$error = "";

$imageFolder = __DIR__ . "/../assets/images/";

if (!is_dir($imageFolder)) {
    mkdir($imageFolder, 0775, true);
}

$categories = mysqli_query(
    $conn,
    "SELECT * FROM categories ORDER BY name ASC"
);

$restaurants = mysqli_query(
    $conn,
    "SELECT * FROM restaurants ORDER BY name ASC"
);

if (!$categories || !$restaurants) {
    die("Database Error: " . mysqli_error($conn));
}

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

    elseif (
        !isset($_FILES["image"]) ||
        $_FILES["image"]["error"] != UPLOAD_ERR_OK
    ) {
        $error = "Please select a product image.";
    }

    else {

        $tmpName = $_FILES["image"]["tmp_name"];
        $fileSize = $_FILES["image"]["size"];
        $originalName = $_FILES["image"]["name"];

        $extension = strtolower(
            pathinfo($originalName, PATHINFO_EXTENSION)
        );

        $allowedExtensions = ["jpg", "jpeg", "png", "webp", "gif"];

        $imageInfo = getimagesize($tmpName);

        if (
            !in_array($extension, $allowedExtensions, true) ||
            $imageInfo === false
        ) {
            $error = "Please select a valid image file.";
        }

        elseif ($fileSize > 5 * 1024 * 1024) {
            $error = "Image size must be less than 5 MB.";
        }

        else {

            $imageName = "product_" .
                bin2hex(random_bytes(8)) .
                "." . $extension;

            $imagePath = $imageFolder . $imageName;

            if (move_uploaded_file($tmpName, $imagePath)) {

                $stmt = mysqli_prepare(
                    $conn,
                    "INSERT INTO products
                    (
                        name,
                        category_id,
                        price,
                        stock,
                        description,
                        quality,
                        manufacture_date,
                        expired_date,
                        image,
                        restaurants_id
                    )
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
                );

                if (!$stmt) {
                    $error = mysqli_error($conn);
                    unlink($imagePath);
                } else {

                    mysqli_stmt_bind_param(
                        $stmt,
                        "sidisssssi",
                        $name,
                        $category_id,
                        $price,
                        $stock,
                        $description,
                        $quality,
                        $manufacture_date,
                        $expired_date,
                        $imageName,
                        $restaurants_id
                    );

                    if (mysqli_stmt_execute($stmt)) {

                        mysqli_stmt_close($stmt);

                        header("Location: index.php?success=added");
                        exit();

                    } else {

                        $error = mysqli_stmt_error($stmt);

                        mysqli_stmt_close($stmt);

                        if (is_file($imagePath)) {
                            unlink($imagePath);
                        }
                    }
                }

            } else {
                $error = "Image upload failed. Check images folder permission.";
            }
        }
    }
}

include "../includes/header.php";
?>

<div class="container mt-4">

    <div class="card">

        <div class="card-header">
            <h3>Add Product</h3>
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
                        value="<?php echo htmlspecialchars($_POST["name"] ?? ""); ?>"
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
                                <?php echo (($_POST["category_id"] ?? "") == $cat["id"]) ? "selected" : ""; ?>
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
                                <?php echo (($_POST["restaurants_id"] ?? "") == $restaurant["id"]) ? "selected" : ""; ?>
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
                        value="<?php echo htmlspecialchars($_POST["price"] ?? ""); ?>"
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
                        value="<?php echo htmlspecialchars($_POST["stock"] ?? ""); ?>"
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
                    ><?php echo htmlspecialchars($_POST["description"] ?? ""); ?></textarea>
                </div>

                <div class="mb-3">
                    <label>Quality</label>

                    <select name="quality" class="form-select" required>
                        <option value="">Select Quality</option>

                        <?php foreach ($qualities as $q) { ?>
                            <option
                                value="<?php echo htmlspecialchars($q); ?>"
                                <?php echo (($_POST["quality"] ?? "") == $q) ? "selected" : ""; ?>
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
                        value="<?php echo htmlspecialchars($_POST["manufacture_date"] ?? ""); ?>"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label>Expiry Date</label>
                    <input
                        type="date"
                        name="expired_date"
                        class="form-control"
                        value="<?php echo htmlspecialchars($_POST["expired_date"] ?? ""); ?>"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label>Product Image</label>

                    <input
                        type="file"
                        name="image"
                        class="form-control"
                        accept=".jpg,.jpeg,.png,.webp,.gif"
                        required
                    >

                    <small class="text-muted">
                        JPG, JPEG, PNG, WEBP, GIF — Maximum 5 MB
                    </small>
                </div>

                <button type="submit" class="btn btn-primary">
                    Add Product
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>
    </div>

</div>

<?php include "../includes/footer.php"; ?>