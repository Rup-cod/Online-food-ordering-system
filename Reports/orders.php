<?php

require_once "../config/db.php";

$sql = "SELECT
            orders.order_id,
            customer.name AS user_name,
            products.name AS product_name,
            orders.quantity,
            orders.order_date,
            orders.price,
            orders.total_amount,
            orders.status
        FROM orders

        LEFT JOIN customer
        ON orders.user_id = customer.id

        LEFT JOIN products
        ON orders.product_id = products.id

        ORDER BY orders.order_id DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Orders Report Error: " . mysqli_error($conn));
}

include "../includes/header.php";
?>

<div class="container-fluid mt-4">

    <div class="card shadow-sm">

        <div class="card-header bg-danger text-white">
            <h3 class="mb-0">Orders Report</h3>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="table-dark">
                        <tr>
                            <th>Order ID</th>
                            <th>Customer Name</th>
                            <th>Product Name</th>
                            <th>Quantity</th>
                            <th>Order Date</th>
                            <th>Price</th>
                            <th>Total Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (mysqli_num_rows($result) > 0) { ?>

                        <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                            <tr>

                                <td>
                                    <?php echo $row['order_id']; ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['user_name'] ?? 'User Not Found'); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['product_name'] ?? 'Product Not Found'); ?>
                                </td>

                                <td>
                                    <?php echo $row['quantity']; ?>
                                </td>

                                <td>
                                    <?php echo $row['order_date']; ?>
                                </td>

                                <td>
                                    ₹<?php echo number_format((float)$row['price'], 2); ?>
                                </td>

                                <td>
                                    ₹<?php echo number_format((float)$row['total_amount'], 2); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['status']); ?>
                                </td>

                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td colspan="8" class="text-center">
                                No Orders Found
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