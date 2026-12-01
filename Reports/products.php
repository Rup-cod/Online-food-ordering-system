<?php

require_once "../config/db.php";

$sql = "SELECT
            products.id,
            products.name,
            categories.name AS category_name,
            products.price,
            products.stock,
            products.description,
            products.quality,
            products.manufacture_date,
            products.expired_date,
            products.created_at

        FROM products

        LEFT JOIN categories
        ON products.category_id = categories.id

        ORDER BY products.id DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Products Report Error: " . mysqli_error($conn));
}

include "../includes/header.php";
?>

<div class="container-fluid mt-4">

    <div class="card shadow-sm">

        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Products Report</h3>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="table-dark">
                        <tr>
                            <th>Product ID</th>
                            <th>Product Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Description</th>
                            <th>Quality</th>
                            <th>Manufacture Date</th>
                            <th>Expiry Date</th>
                            <th>Created At</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (mysqli_num_rows($result) > 0) { ?>

                        <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                            <tr>

                                <td>
                                    <?php echo $row['id']; ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['name']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['category_name'] ?? 'No Category'); ?>
                                </td>

                                <td>
                                    ₹<?php echo number_format((float)$row['price'], 2); ?>
                                </td>

                                <td>
                                    <?php echo $row['stock']; ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['description'] ?? ''); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['quality']); ?>
                                </td>

                                <td>
                                    <?php echo $row['manufacture_date'] ?? ''; ?>
                                </td>

                                <td>
                                    <?php echo $row['expired_date'] ?? ''; ?>
                                </td>

                                <td>
                                    <?php echo $row['created_at'] ?? ''; ?>
                                </td>

                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td colspan="10" class="text-center">
                                No Products Found
                            </td>
                        </tr>

                    <?php } ?>

                    </tbody>

                </table>

            </div>

            <a href="index.php" class="btn btn-secondary">
                Back to Reports
            </a>

        </div>

    </div>

</div>

<?php include "../includes/footer.php"; ?>