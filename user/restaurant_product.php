<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../config/db.php";


// =====================================
// 1. GET RESTAURANT ID
// =====================================

$restaurant_id = 0;

if (isset($_GET['id'])) {

    $restaurant_id = (int)$_GET['id'];

} elseif (isset($_GET['restaurant_id'])) {

    $restaurant_id = (int)$_GET['restaurant_id'];

}

if ($restaurant_id <= 0) {
    die("Invalid Restaurant ID!");
}


// =====================================
// 2. FETCH RESTAURANT DETAILS
// =====================================

$restaurant_sql = "
    SELECT *
    FROM restaurants
    WHERE id = ?
";

$restaurant_stmt = mysqli_prepare($conn, $restaurant_sql);

if (!$restaurant_stmt) {
    die("Restaurant Query Error!");
}

mysqli_stmt_bind_param(
    $restaurant_stmt,
    "i",
    $restaurant_id
);

mysqli_stmt_execute($restaurant_stmt);

$restaurant_result = mysqli_stmt_get_result($restaurant_stmt);

$restaurant = mysqli_fetch_assoc($restaurant_result);

mysqli_stmt_close($restaurant_stmt);


if (!$restaurant) {
    die("Restaurant Not Found!");
}


// =====================================
// 3. FETCH RESTAURANT PRODUCTS
// =====================================

$product_sql = "
    SELECT *
    FROM products
    WHERE restaurants_id = ?
    ORDER BY id DESC
";

$product_stmt = mysqli_prepare($conn, $product_sql);

if (!$product_stmt) {
    die("Product Query Error!");
}

mysqli_stmt_bind_param(
    $product_stmt,
    "i",
    $restaurant_id
);

mysqli_stmt_execute($product_stmt);

$product_result = mysqli_stmt_get_result($product_stmt);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        <?php echo htmlspecialchars($restaurant['name']); ?> | Our Menu
    </title>


    <!-- BOOTSTRAP CSS -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">


    <!-- COMMON CSS -->

    <link
        rel="stylesheet"
        href="/onlinefood/assets/css/style.css">


    <style>

        /* =====================================
           BODY
        ===================================== */

        body {

            background: #fffaf5;

            color: #292929;

        }


        /* =====================================
           RESTAURANT BANNER
        ===================================== */

        .restaurant-hero {

            background: linear-gradient(135deg, #6f1d1b, #c44536);

            color: white;

            padding: 45px 20px;

            border-radius: 0 0 28px 28px;

            margin-bottom: 35px;

            text-align: center;

        }


        .restaurant-hero h1 {

            font-size: 36px;

            font-weight: 800;

            margin-bottom: 12px;

        }


        .restaurant-hero p {

            margin-bottom: 0;

            font-size: 16px;

            color: #fff1e9;

        }


        /* =====================================
           MENU HEADING
        ===================================== */

        .menu-heading {

            font-weight: 800;

            color: #542018;

            margin-bottom: 8px;

        }


        .menu-subtitle {

            color: #777;

            margin-bottom: 28px;

        }


        /* =====================================
           PRODUCT CARD
        ===================================== */

        .product-card {

            border: none;

            border-radius: 18px;

            overflow: hidden;

            background: white;

            box-shadow: 0 5px 18px rgba(70, 35, 20, 0.09);

            transition: all 0.3s ease;

        }


        .product-card:hover {

            transform: translateY(-7px);

            box-shadow: 0 12px 28px rgba(70, 35, 20, 0.16);

        }


        /* =====================================
           PRODUCT IMAGE
        ===================================== */

        .product-image {

            width: 100%;

            height: 225px;

            object-fit: cover;

            background: #f1e9e2;

            display: block;

        }


        /* =====================================
           PRODUCT BODY
        ===================================== */

        .product-card .card-body {

            padding: 18px;

        }


        /* =====================================
           PRODUCT NAME
        ===================================== */

        .product-name {

            font-size: 21px;

            font-weight: 700;

            color: #333;

            text-align: left;

            margin-bottom: 15px;

        }


        /* =====================================
           PRODUCT PRICE BOX
        ===================================== */

        .price-row {

            display: flex;

            justify-content: space-between;

            align-items: center;

            padding: 12px;

            background: #fff5ee;

            border-radius: 10px;

            margin-bottom: 15px;

        }


        .price-label {

            color: #777;

            font-size: 15px;

            font-weight: 600;

        }


        .product-price {

            color: #ed6820;

            font-size: 21px;

            font-weight: 800;

        }


        /* =====================================
           AVAILABILITY
        ===================================== */

        .availability {

            text-align: left;

            color: #27865c;

            font-size: 14px;

            font-weight: 700;

            margin-bottom: 18px;

        }


        .availability-dot {

            display: inline-block;

            width: 9px;

            height: 9px;

            background: #27865c;

            border-radius: 50%;

            margin-right: 7px;

        }


        .out-of-stock {

            color: #dc3545;

        }


        .out-of-stock .availability-dot {

            background: #dc3545;

        }


        /* =====================================
           ORANGE ORDER NOW BUTTON
        ===================================== */

        .product-card .card-body .order-button {

            background-color: #e77c50 !important;

            color: #ffffff !important;

            border: 1px solid #e77c50 !important;

            border-radius: 10px !important;

            padding: 12px 15px !important;

            font-size: 16px !important;

            font-weight: 700 !important;

            width: 100% !important;

            display: block !important;

            opacity: 1 !important;

            box-shadow: none !important;

            text-decoration: none !important;

            transition: all 0.3s ease !important;

        }


        /* BUTTON HOVER */

        .product-card .card-body .order-button:hover {

            background-color: #d45e36 !important;

            border-color: #d45e36 !important;

            color: #ffffff !important;

        }


        /* BUTTON FOCUS */

        .product-card .card-body .order-button:focus {

            background-color: #e77c50 !important;

            color: #ffffff !important;

            box-shadow: none !important;

        }


        /* DISABLED BUTTON */

        .product-card .card-body .order-button:disabled {

            background-color: #999 !important;

            border-color: #999 !important;

            color: white !important;

            cursor: not-allowed;

        }


        /* =====================================
           LOGIN BUTTON
        ===================================== */

        .product-card .login-button {

            background-color: #e77c50 !important;

            color: white !important;

            border: 1px solid #e77c50 !important;

            border-radius: 10px;

            padding: 12px;

            font-weight: 700;

        }


        .product-card .login-button:hover {

            background-color: #d45e36 !important;

            color: white !important;

        }


        /* =====================================
           BACK BUTTON
        ===================================== */

        .back-button {

            border-radius: 10px;

            padding: 12px 25px;

            font-weight: 600;

        }


        /* =====================================
           EMPTY PRODUCTS
        ===================================== */

        .empty-products {

            background: white;

            padding: 35px 20px;

            border-radius: 16px;

            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);

        }


        /* =====================================
           RESPONSIVE DESIGN
        ===================================== */

        @media (max-width: 576px) {

            .restaurant-hero {

                padding: 32px 15px;

            }

            .restaurant-hero h1 {

                font-size: 28px;

            }

            .product-image {

                height: 210px;

            }

            .product-name {

                font-size: 18px;

            }

            .product-price {

                font-size: 18px;

            }

        }

    </style>

</head>


<body>


<?php include "header.php"; ?>


<!-- =====================================
     RESTAURANT BANNER
===================================== -->

<section class="restaurant-hero">

    <div class="container">

        <h1>

            🍽️ <?php echo htmlspecialchars($restaurant['name']); ?>

        </h1>

        <p>

            Discover delicious food and choose your favourite meal!

        </p>

    </div>

</section>



<!-- =====================================
     PRODUCTS SECTION
===================================== -->

<div class="container mb-5">


    <div class="text-center">

        <h2 class="menu-heading">

            Explore Our Menu

        </h2>

        <p class="menu-subtitle">

            Fresh food, delicious taste and great choices for you.

        </p>

    </div>



    <div class="row">


        <?php if ($product_result && mysqli_num_rows($product_result) > 0) { ?>


            <?php while ($product = mysqli_fetch_assoc($product_result)) { ?>


                <?php

                // PRODUCT IMAGE

                $image_name = trim($product['image'] ?? '');

                $image_name = basename(
                    str_replace("\\", "/", $image_name)
                );

                $image_path = "../assets/images/food corner.jpg";

                $image_disk_path = dirname(__DIR__) .
                    "/assets/images/" . $image_name;


                if (
                    $image_name !== "" &&
                    is_file($image_disk_path)
                ) {

                    $image_path = "../assets/images/" .
                        rawurlencode($image_name) .
                        "?v=" . filemtime($image_disk_path);

                }


                // PRODUCT PRICE

                $price = isset($product['price'])
                    ? (float)$product['price']
                    : 0;


                // PRODUCT STOCK

                $stock = isset($product['stock'])
                    ? (int)$product['stock']
                    : 1;

                ?>


                <!-- PRODUCT CARD -->

                <div class="col-lg-4 col-md-6 col-sm-6 mb-4">


                    <div class="card product-card h-100">


                        <!-- PRODUCT IMAGE -->

                        <img

                            src="<?php echo htmlspecialchars($image_path, ENT_QUOTES, 'UTF-8'); ?>"

                            class="product-image"

                            alt="<?php echo htmlspecialchars($product['name']); ?>"

                            onerror="this.onerror=null; this.src='../assets/images/food corner.jpg';">



                        <div class="card-body d-flex flex-column">


                            <!-- PRODUCT NAME -->

                            <h5 class="product-name">

                                <?php echo htmlspecialchars($product['name']); ?>

                            </h5>



                            <!-- PRODUCT PRICE BOX -->

                            <div class="price-row">

                                <span class="price-label">

                                    Price

                                </span>


                                <span class="product-price">

                                    ₹<?php echo number_format($price, 2); ?>

                                </span>

                            </div>



                            <!-- PRODUCT AVAILABILITY -->

                            <?php if ($stock > 0) { ?>


                                <div class="availability">

                                    <span class="availability-dot"></span>

                                    Available to Order

                                </div>


                            <?php } else { ?>


                                <div class="availability out-of-stock">

                                    <span class="availability-dot"></span>

                                    Out of Stock

                                </div>


                            <?php } ?>



                            <!-- ORDER BUTTON -->

                            <div class="mt-auto">

                                <?php if (isset($_SESSION['customer_id'])) { ?>


                                    <form method="POST" action="checkout.php">


                                        <input

                                            type="hidden"

                                            name="product_id"

                                            value="<?php echo (int)$product['id']; ?>">


                                        <input

                                            type="hidden"

                                            name="quantity"

                                            value="1">


                                        <button

                                            type="submit"

                                            class="order-button"

                                            <?php echo ($stock <= 0) ? 'disabled' : ''; ?>>

                                            🛒 Order Now

                                        </button>


                                    </form>


                                <?php } else { ?>


                                    <a

                                        href="login.php"

                                        class="btn login-button w-100">

                                        Login to Order

                                    </a>


                                <?php } ?>

                            </div>


                        </div>


                    </div>


                </div>


            <?php } ?>


        <?php } else { ?>


            <!-- NO PRODUCTS AVAILABLE -->

            <div class="col-12">

                <div class="empty-products text-center">

                    <h4 class="text-secondary mb-3">

                        No Products Available

                    </h4>

                    <p class="text-muted mb-0">

                        This restaurant does not have any products yet.
                        Please check again later.

                    </p>

                </div>

            </div>


        <?php } ?>


    </div>



    <!-- BACK BUTTON -->

    <div class="text-center mt-4">

        <a

            href="restaurants.php"

            class="btn btn-dark back-button">

            ← Back to Restaurants

        </a>

    </div>


</div>



<?php

// CLOSE PRODUCT STATEMENT

mysqli_stmt_close($product_stmt);


// FOOTER

include "footer.php";

?>


</body>

</html>