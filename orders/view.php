<?php

require_once "../config/db.php";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$order_id = mysqli_real_escape_string($conn, $_GET['id']);

$sql = "SELECT 
            orders.*,
            customer.name AS user_name,
            products.name AS product_name
        FROM orders
        LEFT JOIN customer
        ON orders.user_id = customer.id
        LEFT JOIN products
        ON orders.product_id = products.id
        WHERE orders.order_id = '$order_id'";

$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    echo "Order not found.";
    exit;
}

$order = mysqli_fetch_assoc($result);

include "../includes/header.php";
?>



        <div class="col-md-9 col-lg-10">

            <div class="card mt-3">

                <div class="card-header">
                    <h3 class="mb-0">Order Details</h3>
                </div>

                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table table-bordered">

                            <tr>
                                <th>Order_ID</th>
                                <td>
                                    <?php echo $order['order_id']; ?>
                                </td>
                            </tr>

                            <tr>
                                <th>User Name</th>
                                <td>
                                    <?php echo htmlspecialchars($order['user_name'] ?? 'User Not Found'); ?>
                                </td>
                            </tr>

                            <tr>
                                <th>Product Name</th>
                                <td>
                                    <?php echo htmlspecialchars($order['product_name'] ?? 'Product Not Found'); ?>
                                </td>
                            </tr>

                            <tr>
                                <th>Quantity</th>
                                <td>
                                    <?php echo $order['quantity']; ?>
                                </td>
                            </tr>

                            <tr>
                                <th>Order Date</th>
                                <td>
                                    <?php echo $order['order_date']; ?>
                                </td>
                            </tr>

                            <tr>
                                <th>Price</th>
                                <td>
                                    ₹<?php echo number_format($order['price'], 2); ?>
                                </td>
                            </tr>

                            <tr>
                                <th>Total Amount</th>
                                <td>
                                    ₹<?php echo number_format($order['total_amount'], 2); ?>
                                </td>
                            </tr>

                            <tr>
                                <th>Status</th>
                                <td>
                                    <?php echo htmlspecialchars($order['status']); ?>
                                </td>
                            </tr>

                        </table>

                    </div>

                    <a href="index.php" class="btn btn-secondary">
                        Back to Orders
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include "../includes/footer.php"; ?>