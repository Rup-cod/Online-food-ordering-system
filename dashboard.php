<?php

session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

require_once "config/db.php";

include "includes/header.php";

?>

<h2>Dashboard</h2>

<p class="text-muted">
    Welcome to Online Food
</p>

<?php

$result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM `products`"
);

if (!$result) {
    die("Products Query Error: " . mysqli_error($conn));
}

$row = mysqli_fetch_assoc($result);
$products = $row['total'];

$result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM `categories`"
);

if (!$result) {
    die("Categories Query Error: " . mysqli_error($conn));
}

$row = mysqli_fetch_assoc($result);
$categories = $row['total'];


$result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM `restaurants`"
);

if (!$result) {
    die("Restaurants Query Error: " . mysqli_error($conn));
}

$row = mysqli_fetch_assoc($result);
$restaurants = $row['total'];


$result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM `customer`"
);

if (!$result) {
    die("Customers Query Error: " . mysqli_error($conn));
}

$row = mysqli_fetch_assoc($result);
$customers = $row['total'];

$result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM `orders`"
);

if (!$result) {
    die("Orders Query Error: " . mysqli_error($conn));
}

$row = mysqli_fetch_assoc($result);
$orders = $row['total'];



$result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM `contact us`"
);

if (!$result) {
    die("Contact Us Query Error: " . mysqli_error($conn));
}

$row = mysqli_fetch_assoc($result);
$contacts = $row['total'];

?>


<div class="row g-3 mt-3">


    <div class="col-md-4">

        <div class="card p-3 border-primary">

            <h5>Products</h5>

            <h2>
                <?php echo $products; ?>
            </h2>

            <a href="products/index.php"
               class="btn btn-primary">

                View Products

            </a>

        </div>

    </div>


    <div class="col-md-4">

        <div class="card p-3 border-success">

            <h5>Categories</h5>

            <h2>
                <?php echo $categories; ?>
            </h2>

            <a href="categories/index.php"
               class="btn btn-success">

                View Categories

            </a>

        </div>

    </div>



    <div class="col-md-4">

        <div class="card p-3 border-warning">

            <h5>Restaurants</h5>

            <h2>
                <?php echo $restaurants; ?>
            </h2>

            <a href="restaurants/index.php"
               class="btn btn-warning">

                View Restaurants

            </a>

        </div>

    </div>



    <div class="col-md-4">

        <div class="card p-3 border-info">

            <h5>Customers</h5>

            <h2>
                <?php echo $customers; ?>
            </h2>

            <a href="customers/index.php"
               class="btn btn-info">

                View Customers

            </a>

        </div>

    </div>


    <div class="col-md-4">

        <div class="card p-3 border-danger">

            <h5>Orders</h5>

            <h2>
                <?php echo $orders; ?>
            </h2>

            <a href="orders/index.php"
               class="btn btn-danger">

                View Orders

            </a>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card p-3 border-dark">

            <h5>Contact Us</h5>

            <h2>
                <?php echo $contacts; ?>
            </h2>

            <a href="/onlinefood/contact_us/index.php"
               class="btn btn-dark">

                View Messages

            </a>

        </div>

    </div>

    <!--Reports card-->
    <div class="col-md-4">

    <div class="card p-3 border-secondary">

        <h5>Reports</h5>

        <p class="text-muted">
            View all system reports.
        </p>

        <a href="Reports/index.php"
           class="btn btn-secondary">

            View Reports

        </a>

    </div>

</div>
    </div>


</div>


<?php include "includes/footer.php"; ?>