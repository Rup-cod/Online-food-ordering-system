<?php
require_once "../config/db.php";

$query = "
    SELECT 
        p.*,
        c.name AS category_name,
        r.name AS restaurant_name
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN restaurants r ON p.restaurants_id = r.id
    ORDER BY p.id DESC
";

$result = mysqli_query($conn, $query);

if (!$result) {
    die("Database Error: " . mysqli_error($conn));
}

include "../includes/header.php";
?>

<div class="container-fluid mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Manage Products</h3>

        <a href="add.php" class="btn btn-primary">
            + Add Product
        </a>
    </div>

    <?php if (isset($_GET["success"])) { ?>
        <div class="alert alert-success">
            <?php
            if ($_GET["success"] == "added") {
                echo "Product added successfully!";
            } elseif ($_GET["success"] == "updated") {
                echo "Product updated successfully!";
            } elseif ($_GET["success"] == "deleted") {
                echo "Product deleted successfully!";
            }
            ?>
        </div>
    <?php } ?>

    <div class="card">
        <div class="card-body table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Restaurant</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Quality</th>
                        <th>Manufacture</th>
                        <th>Expiry</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (mysqli_num_rows($result) > 0) { ?>

                    <?php while ($row = mysqli_fetch_assoc($result)) {

                        $imageName = basename(
                            str_replace("\\", "/", trim($row["image"] ?? ""))
                        );

                        $imagePath = "../assets/images/" .
                            rawurlencode($imageName);
                    ?>

                        <tr>

                            <td>
                                <?php echo (int)$row["id"]; ?>
                            </td>

                            <td>
                                <?php if (
                                    $imageName != "" &&
                                    is_file(__DIR__ . "/../assets/images/" . $imageName)
                                ) { ?>

                                    <img
                                        src="<?php echo htmlspecialchars($imagePath); ?>"
                                        width="75"
                                        height="65"
                                        style="object-fit:cover;border-radius:8px;"
                                        alt="Product Image"
                                    >

                                <?php } else { ?>

                                    <span class="text-danger">
                                        Image Not Found
                                    </span>

                                <?php } ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["name"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["category_name"] ?? "N/A"); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["restaurant_name"] ?? "N/A"); ?>
                            </td>

                            <td>
                                ₹<?php echo number_format((float)$row["price"], 2); ?>
                            </td>

                            <td>
                                <?php echo (int)$row["stock"]; ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["quality"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["manufacture_date"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["expired_date"]); ?>
                            </td>

                            <td>
                                <a
                                    href="edit.php?id=<?php echo (int)$row["id"]; ?>"
                                    class="btn btn-sm btn-warning mb-1"
                                >
                                    Edit
                                </a>

                                <a
                                    href="delete.php?id=<?php echo (int)$row["id"]; ?>"
                                    class="btn btn-sm btn-danger mb-1"
                                    onclick="return confirm('Are you sure you want to delete this product?');"
                                >
                                    Delete
                                </a>
                            </td>

                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="11" class="text-center">
                            No Products Found!
                        </td>
                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>
    </div>

</div>

<?php include "../includes/footer.php"; ?>