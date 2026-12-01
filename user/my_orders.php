<?php

session_start();

require_once "../config/db.php";

/** @var mysqli $conn */

// Check customer login
if (!isset($_SESSION["customer_id"])) {
    header("Location: login.php");
    exit;
}

$customer_id = (int) $_SESSION["customer_id"];

// Current page for active navbar
$currentPage = basename($_SERVER["PHP_SELF"]);

$isLoggedIn = true;

// Fetch customer orders
$sql = "SELECT
            orders.order_id,
            orders.quantity,
            orders.order_date,
            orders.price,
            orders.total_amount,
            orders.status,
            products.name AS product_name
        FROM orders
        INNER JOIN products
            ON orders.product_id = products.id
        WHERE orders.user_id = $customer_id
        ORDER BY orders.order_id DESC";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Orders - Online Food</title>

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Website CSS -->
    <link
        rel="stylesheet"
        href="/onlinefood/assets/css/style.css"
    >

    <!-- User Side CSS -->
    <link
        rel="stylesheet"
        href="/onlinefood/assets/css/user-style.css"
    >

    <style>

        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: #f8f9fc;
            color: #343a40;
        }

        /* =========================
           NAVBAR
        ========================= */

        .user-navbar {
            background: #171313;
            padding: 15px 25px;
            width: 100%;
        }

        /* =========================
           MY ORDERS HERO SECTION
        ========================= */

        .orders-hero {
            background: linear-gradient(
                120deg,
                #ff3d0a,
                #f52b08,
                #ff4b16
            );

            color: #ffffff;
            padding: 48px 20px;
            text-align: center;

            border-radius: 0 0 35px 35px;

            box-shadow: 0 5px 18px rgba(255, 61, 10, 0.15);
        }

        .orders-hero h1 {
            font-size: 44px;
            font-weight: 800;
            margin: 0 0 12px;
            letter-spacing: 0.5px;
        }

        .orders-hero p {
            font-size: 17px;
            margin: 0;
            color: #fff0e9;
        }

        /* =========================
           MAIN CONTENT
        ========================= */

        .orders-container {
            max-width: 1250px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .orders-heading {
            text-align: center;
            margin-bottom: 30px;
        }

        .orders-heading h2 {
            color: #343a40;
            font-size: 34px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .heading-line {
            width: 90px;
            height: 4px;
            background: #ff4015;
            border-radius: 10px;
            margin: 0 auto 15px;
        }

        .orders-heading p {
            color: #858b95;
            font-size: 15px;
            margin: 0;
        }

        /* =========================
           ORDERS CARD
        ========================= */

        .orders-card {
            background: #ffffff;
            border-radius: 15px;
            padding: 22px;

            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.07);

            border: 1px solid #eeeeee;
        }

        /* =========================
           TABLE
        ========================= */

        .orders-table {
            width: 100%;
            margin: 0;
            vertical-align: middle;
            border-color: #e6e8ec;
        }

        .orders-table thead th {
            background: #252c38;
            color: #ffffff;
            padding: 16px 14px;
            font-size: 14px;
            font-weight: 700;
            white-space: nowrap;
            border-color: #3c4554;
        }

        .orders-table thead th:first-child {
            border-top-left-radius: 7px;
        }

        .orders-table thead th:last-child {
            border-top-right-radius: 7px;
        }

        .orders-table tbody td {
            padding: 15px 14px;
            font-size: 14px;
            color: #505663;
            background: #ffffff;
        }

        .orders-table tbody tr {
            transition: background 0.2s ease;
        }

        .orders-table tbody tr:hover td {
            background: #fff4ef;
        }

        /* =========================
           ORDER STATUS
        ========================= */

        .status {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .pending {
            background: #fff0cf;
            color: #986400;
        }

        .delivered {
            background: #d8f3e2;
            color: #187543;
        }

        .other-status {
            background: #e4e9f2;
            color: #39475b;
        }

        /* =========================
           EMPTY ORDERS
        ========================= */

        .empty-message {
            text-align: center;
            padding: 45px 15px;
        }

        .empty-message h4 {
            font-size: 25px;
            font-weight: 700;
            color: #343a40;
            margin-bottom: 12px;
        }

        .empty-message p {
            color: #777777;
        }

        .products-btn {
            display: inline-block;
            margin-top: 12px;
            padding: 12px 25px;

            background: #ff4015;
            color: #ffffff;

            text-decoration: none;
            border-radius: 25px;

            font-weight: 700;
            transition: 0.3s;
        }

        .products-btn:hover {
            background: #d92c08;
            color: #ffffff;
            transform: translateY(-2px);
        }

        /* =========================
           RESPONSIVE DESIGN
        ========================= */

        @media (max-width: 768px) {

            .orders-hero {
                padding: 35px 15px;
                border-radius: 0 0 25px 25px;
            }

            .orders-hero h1 {
                font-size: 30px;
            }

            .orders-hero p {
                font-size: 14px;
                line-height: 1.6;
            }

            .orders-container {
                margin: 25px auto;
                padding: 0 12px;
            }

            .orders-heading h2 {
                font-size: 27px;
            }

            .orders-card {
                padding: 12px;
                border-radius: 10px;
            }

            .orders-table thead th,
            .orders-table tbody td {
                padding: 11px;
                font-size: 12px;
            }

        }

    </style>

</head>

<body>

    <!-- Same Common Navbar -->
    <nav class="navbar navbar-expand-lg user-navbar">

        <?php require_once "header.php"; ?>

    </nav>

    <!-- My Orders Hero Section -->
    <section class="orders-hero">

        <h1>🛒 My Orders</h1>

        <p>
            Track your orders and check the status of your delicious food!
        </p>

    </section>

    <!-- Orders Content -->
    <main class="orders-container">

        <!-- Section Heading -->
        <div class="orders-heading">

            <h2>My Orders</h2>

            <div class="heading-line"></div>

            <p>
                View your order details, payment amounts and delivery status.
            </p>

        </div>

        <!-- Orders Table Card -->
        <div class="orders-card">

            <?php if ($result && mysqli_num_rows($result) > 0) { ?>

                <div class="table-responsive">

                    <table class="table table-bordered table-striped orders-table">

                        <thead>

                            <tr>
                                <th>Order ID</th>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Total Amount</th>
                                <th>Order Date</th>
                                <th>Status</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                                <tr>

                                    <td>
                                        <?php
                                        echo htmlspecialchars(
                                            (string) $row["order_id"]
                                        );
                                        ?>
                                    </td>

                                    <td>
                                        <?php
                                        echo htmlspecialchars(
                                            (string) $row["product_name"]
                                        );
                                        ?>
                                    </td>

                                    <td>
                                        <?php
                                        echo htmlspecialchars(
                                            (string) $row["quantity"]
                                        );
                                        ?>
                                    </td>

                                    <td>
                                        ₹<?php
                                        echo number_format(
                                            (float) $row["price"],
                                            2
                                        );
                                        ?>
                                    </td>

                                    <td>
                                        <strong>
                                            ₹<?php
                                            echo number_format(
                                                (float) $row["total_amount"],
                                                2
                                            );
                                            ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <?php
                                        echo htmlspecialchars(
                                            (string) $row["order_date"]
                                        );
                                        ?>
                                    </td>

                                    <td>

                                        <?php

                                        $status = (string) $row["status"];

                                        if (strtolower($status) === "pending") {

                                            echo '<span class="status pending">Pending</span>';

                                        } elseif (strtolower($status) === "delivered") {

                                            echo '<span class="status delivered">Delivered</span>';

                                        } else {

                                            echo '<span class="status other-status">'
                                                . htmlspecialchars($status)
                                                . '</span>';

                                        }

                                        ?>

                                    </td>

                                </tr>

                            <?php } ?>

                        </tbody>

                    </table>

                </div>

            <?php } elseif ($result) { ?>

                <div class="empty-message">

                    <h4>No Orders Yet!</h4>

                    <p>
                        You have not placed any orders yet.
                        Explore our products and order your favourite food.
                    </p>

                    <a href="products.php" class="products-btn">
                        Explore Products
                    </a>

                </div>

            <?php } else { ?>

                <div class="alert alert-danger mb-0">

                    Unable to load orders. Please check your database query.

                </div>

            <?php } ?>

        </div>

    </main>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>