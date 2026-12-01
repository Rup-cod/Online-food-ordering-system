<?php

require_once "../config/db.php";

$sql = "SELECT 
            orders.*,
            customer.name AS user_name,
            products.name AS product_name
        FROM orders
        LEFT JOIN customer 
        ON orders.user_id = customer.id
        LEFT JOIN products 
        ON orders.product_id = products.id
        ORDER BY orders.order_id DESC";

$result = mysqli_query($conn, $sql);

include "../includes/header.php";
?>


        <div class="col-md-9 col-lg-10">

            <div class="card mt-3">

                <div class="card-header">
                    <h3 class="mb-0">Orders Management</h3>
                </div>

                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table table-bordered table-hover">

                            <thead>

                                <tr>
                                    <th>Order_ID</th>
                                    <th>User Name</th>
                                    <th>Product Name</th>
                                    <th>Quantity</th>
                                    <th>Order Date</th>
                                    <th>Price</th>
                                    <th>Total Amount</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>

                            </thead>

                            <tbody>

                            <?php

                            if (mysqli_num_rows($result) > 0) {

                                while ($row = mysqli_fetch_assoc($result)) {

                            ?>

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
                                        ₹<?php echo number_format($row['price'], 2); ?>
                                    </td>

                                    <td>
                                        ₹<?php echo number_format($row['total_amount'], 2); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($row['status']); ?>
                                    </td>

                                    <td>

                                        <a href="view.php?id=<?php echo $row['order_id']; ?>"
                                           class="btn btn-primary btn-sm">
                                            View
                                        </a>

                                        <a href="update_status.php?id=<?php echo $row['order_id']; ?>"
                                           class="btn btn-success btn-sm">
                                            Update Status
                                        </a>

                                    </td>

                                </tr>

                            <?php

                                }

                            } else {

                            ?>

                                <tr>
                                    <td colspan="9" class="text-center">
                                        No Orders Found
                                    </td>
                                </tr>

                            <?php } ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include "../includes/footer.php"; ?>