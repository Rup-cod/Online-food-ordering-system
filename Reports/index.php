<?php

require_once "../config/db.php";

include "../includes/header.php";

// Products Count
$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM products");

if (!$result) {
    die("Products Report Error: " . mysqli_error($conn));
}

$products = mysqli_fetch_assoc($result)['total'];


// Categories Count
$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM categories");

if (!$result) {
    die("Categories Report Error: " . mysqli_error($conn));
}

$categories = mysqli_fetch_assoc($result)['total'];


// Restaurants Count
$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM restaurants");

if (!$result) {
    die("Restaurants Report Error: " . mysqli_error($conn));
}

$restaurants = mysqli_fetch_assoc($result)['total'];


// Customers Count
$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM customer");

if (!$result) {
    die("Customers Report Error: " . mysqli_error($conn));
}

$customers = mysqli_fetch_assoc($result)['total'];


// Orders Count
$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders");

if (!$result) {
    die("Orders Report Error: " . mysqli_error($conn));
}

$orders = mysqli_fetch_assoc($result)['total'];

?>

<div class="container-fluid mt-4">

    <h2>Reports</h2>

    <p class="text-muted">
        Online Food Ordering System - Summary Reports
    </p>

    <div class="row g-3 mt-3">

        <!-- Products Report -->
        <div class="col-md-4">

            <a href="products.php"
               class="text-decoration-none text-dark">

                <div class="card p-3 border-primary shadow-sm h-100">

                    <h5>Products Report</h5>

                    <h2>
                        <?php echo (int)$products; ?>
                    </h2>

                    <p class="text-muted mb-0">
                        Total Products
                    </p>

                </div>

            </a>

        </div>


        <!-- Categories Report -->
        <div class="col-md-4">

            <a href="categories.php"
               class="text-decoration-none text-dark">

                <div class="card p-3 border-success shadow-sm h-100">

                    <h5>Categories Report</h5>

                    <h2>
                        <?php echo (int)$categories; ?>
                    </h2>

                    <p class="text-muted mb-0">
                        Total Categories
                    </p>

                </div>

            </a>

        </div>


        <!-- Restaurants Report -->
        <div class="col-md-4">

            <a href="restaurants.php"
               class="text-decoration-none text-dark">

                <div class="card p-3 border-warning shadow-sm h-100">

                    <h5>Restaurants Report</h5>

                    <h2>
                        <?php echo (int)$restaurants; ?>
                    </h2>

                    <p class="text-muted mb-0">
                        Total Restaurants
                    </p>

                </div>

            </a>

        </div>


        <!-- Customers Report -->
        <div class="col-md-4">

            <a href="customer.php"
               class="text-decoration-none text-dark">

                <div class="card p-3 border-info shadow-sm h-100">

                    <h5>Customers Report</h5>

                    <h2>
                        <?php echo (int)$customers; ?>
                    </h2>

                    <p class="text-muted mb-0">
                        Total Customers
                    </p>

                </div>

            </a>

        </div>


        <!-- Orders Report -->
        <div class="col-md-4">

            <a href="orders.php"
               class="text-decoration-none text-dark">

                <div class="card p-3 border-danger shadow-sm h-100">

                    <h5>Orders Report</h5>

                    <h2>
                        <?php echo (int)$orders; ?>
                    </h2>

                    <p class="text-muted mb-0">
                        Total Orders
                    </p>

                </div>

            </a>

        </div>

    </div>


    <!-- Back to Dashboard -->
    <div class="mt-4">

        <a href="../dashboard.php"
           class="btn btn-secondary">

            Back to Dashboard

        </a>

    </div>

</div>

<?php include "../includes/footer.php"; ?>