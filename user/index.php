<?php

// Show PHP errors during development
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once "../config/db.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check login status
$isLoggedIn = isset($_SESSION["customer_id"]);

// Get customer name
$customerName = $_SESSION["customer_name"]
    ?? $_SESSION["name"]
    ?? "Customer";

include "header.php";

?>

<style>

/* GENERAL */

.home-page {
    background: #fffaf6;
    color: #512b3a;
    padding: 25px 0 50px;
}

.home-page * {
    box-sizing: border-box;
}

/* HERO SECTION */

.home-hero {
    background: linear-gradient(125deg, #512b3a, #74374d, #a64f51);
    color: white;
    border-radius: 25px;
    padding: 50px 35px;
    overflow: hidden;
    box-shadow: 0 12px 30px rgba(81, 43, 58, 0.16);
}

.home-hero h1 {
    font-size: 43px;
    font-weight: 800;
    line-height: 1.3;
    color: white;
}

.home-hero h1 span {
    color: #ffbd91;
}

.home-hero p {
    color: #f7e8e8;
    font-size: 16px;
    line-height: 1.8;
}

.hero-label {
    display: inline-block;
    background: rgba(255,255,255,0.13);
    color: #ffe0c9;
    border-radius: 25px;
    padding: 8px 15px;
    margin-bottom: 20px;
    font-size: 12px;
    font-weight: bold;
    letter-spacing: 1px;
}

.hero-food-circle {
    width: 220px;
    height: 220px;
    background: linear-gradient(145deg, #ffe4ce, #f5a66f);
    border: 8px solid rgba(255,255,255,0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: auto;
    box-shadow: 0 15px 30px rgba(0,0,0,0.15);
}

.hero-food-circle span {
    font-size: 105px;
}

.hero-food-caption {
    display: table;
    margin: 18px auto 0;
    background: white;
    color: #512b3a;
    padding: 10px 17px;
    border-radius: 25px;
    font-size: 13px;
    font-weight: bold;
}

/* BUTTONS */

.btn-home-primary,
.btn-home-secondary {
    display: inline-block;
    padding: 13px 22px;
    margin: 8px 6px 0 0;
    border-radius: 10px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
}

.btn-home-primary {
    background: #f28c52;
    color: #512b3a;
}

.btn-home-primary:hover {
    background: white;
    color: #512b3a;
    transform: translateY(-3px);
}

.btn-home-secondary {
    background: transparent;
    border: 1px solid white;
    color: white;
}

.btn-home-secondary:hover {
    background: white;
    color: #512b3a;
    transform: translateY(-3px);
}

/* BENEFITS */

.home-benefits {
    margin: 30px 0 55px;
}

.benefit-card {
    height: 100%;
    background: white;
    border: 1px solid #f2e5df;
    border-radius: 15px;
    padding: 22px 15px;
    text-align: center;
    transition: 0.3s;
}

.benefit-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(81,43,58,0.10);
}

.benefit-icon {
    font-size: 32px;
    margin-bottom: 10px;
}

.benefit-card h5 {
    color: #512b3a;
    font-weight: bold;
    font-size: 16px;
}

.benefit-card p {
    color: #80636b;
    font-size: 13px;
    margin-bottom: 0;
}

/* SECTION HEADING */

.home-section {
    margin-bottom: 55px;
}

.section-label {
    display: inline-block;
    background: #fff0e5;
    color: #d85e27;
    padding: 7px 15px;
    border-radius: 25px;
    font-size: 12px;
    font-weight: bold;
    letter-spacing: 1px;
}

.home-section-title {
    color: #512b3a;
    font-size: 32px;
    font-weight: 800;
    margin-top: 13px;
}

.heading-line {
    width: 65px;
    height: 4px;
    background: #f28c52;
    border-radius: 10px;
    margin: 15px auto;
}

.section-description {
    color: #80636b;
    font-size: 15px;
}

/* PRODUCT CARDS */

.home-product-card {
    height: 100%;
    background: white;
    border: 1px solid #f2e5df;
    border-radius: 17px;
    overflow: hidden;
    box-shadow: 0 5px 18px rgba(81,43,58,0.07);
    transition: 0.3s;
}

.home-product-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 28px rgba(81,43,58,0.14);
}

.product-image-wrapper {
    height: 220px;
    position: relative;
    overflow: hidden;
    background: #fff3eb;
}

.product-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: 0.4s;
}

.home-product-card:hover .product-image {
    transform: scale(1.06);
}

.product-badge {
    position: absolute;
    top: 12px;
    left: 12px;
    background: white;
    color: #7c354d;
    padding: 7px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.home-product-card .card-body {
    padding: 20px;
}

.product-title {
    color: #512b3a;
    font-size: 19px;
    font-weight: bold;
    line-height: 1.4;
    margin-bottom: 12px;
}

.product-description {
    color: #80636b;
    font-size: 13px;
    line-height: 1.7;
}

.product-price-box {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #fff7f1;
    padding: 12px;
    border-radius: 10px;
    margin: 12px 0;
}

.price-label {
    color: #80636b;
    font-size: 13px;
    font-weight: bold;
}

.product-price {
    color: #d85e27;
    font-size: 21px;
    font-weight: 800;
}

.stock-available {
    color: #218838;
    font-size: 13px;
    font-weight: bold;
}

.stock-unavailable {
    color: #c0392b;
    font-size: 13px;
    font-weight: bold;
}

.btn-order-home,
.btn-disabled-home {
    display: block;
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 10px;
    text-align: center;
    font-size: 14px;
    font-weight: bold;
}

.btn-order-home {
    background: linear-gradient(135deg, #f28c52, #e76f36);
    color: white;
    text-decoration: none;
    transition: 0.3s;
}

.btn-order-home:hover {
    background: #d85e27;
    color: white;
    transform: translateY(-2px);
}

.btn-disabled-home {
    background: #f0e5e2;
    color: #9b7777;
}

.image-placeholder {
    height: 220px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    background: #fff3eb;
    color: #80636b;
}

.image-placeholder span {
    font-size: 45px;
}

/* VIEW ALL BUTTON */

.btn-view-all-home {
    display: inline-block;
    background: #512b3a;
    color: white;
    padding: 14px 26px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
}

.btn-view-all-home:hover {
    background: #74374d;
    color: white;
    transform: translateY(-3px);
}

/* PROMO BANNER */

.home-promo {
    background: linear-gradient(120deg, #fff0e5, #ffe0ce);
    border: 1px solid #f7dfd0;
    border-radius: 20px;
    padding: 30px;
    margin-bottom: 55px;
}

.home-promo h3 {
    color: #512b3a;
    font-weight: 800;
}

.home-promo p {
    color: #80636b;
    line-height: 1.8;
}

.home-promo-icon {
    font-size: 55px;
    text-align: center;
}

.btn-promo-home {
    display: inline-block;
    background: #f28c52;
    color: #512b3a;
    padding: 12px 20px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: bold;
    margin-top: 8px;
}

.btn-promo-home:hover {
    background: #512b3a;
    color: white;
}

/* ACCOUNT AND CONTACT */

.info-card-home {
    height: 100%;
    background: white;
    border: 1px solid #f2e5df;
    border-radius: 18px;
    padding: 30px 22px;
    text-align: center;
    box-shadow: 0 5px 18px rgba(81,43,58,0.06);
    transition: 0.3s;
}

.info-card-home:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(81,43,58,0.12);
}

.info-icon-home {
    font-size: 36px;
    margin-bottom: 15px;
}

.info-card-home h3 {
    color: #512b3a;
    font-size: 23px;
    font-weight: 800;
}

.info-card-home p {
    color: #80636b;
    font-size: 14px;
    line-height: 1.8;
    margin: 15px 0 20px;
}

.btn-info-home {
    display: inline-block;
    background: #512b3a;
    color: white;
    padding: 11px 20px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: bold;
}

.btn-info-home:hover {
    background: #74374d;
    color: white;
}

/* EMPTY PRODUCTS */

.empty-products-home {
    background: white;
    border: 1px solid #f2e5df;
    border-radius: 15px;
    padding: 35px 20px;
    text-align: center;
}

.empty-products-home h4 {
    color: #512b3a;
    font-weight: bold;
}

.empty-products-home p {
    color: #80636b;
}

/* MOBILE */

@media (max-width: 767px) {

    .home-page {
        padding-top: 15px;
    }

    .home-hero {
        padding: 30px 20px;
        border-radius: 18px;
    }

    .home-hero h1 {
        font-size: 30px;
    }

    .home-hero p {
        font-size: 14px;
    }

    .hero-food-circle {
        width: 150px;
        height: 150px;
    }

    .hero-food-circle span {
        font-size: 70px;
    }

    .home-benefits {
        margin-bottom: 40px;
    }

    .home-section-title {
        font-size: 26px;
    }

    .product-image-wrapper {
        height: 190px;
    }

    .home-product-card .card-body {
        padding: 15px;
    }

    .product-title {
        font-size: 17px;
    }

    .product-price {
        font-size: 19px;
    }

    .home-promo {
        padding: 22px 18px;
    }

    .home-promo-icon {
        margin-top: 20px;
    }
}

</style>


<!-- HOME PAGE CONTENT -->

<main class="home-page">

<div class="container">


    <!-- HERO BANNER -->

    <section class="home-hero">

        <div class="row align-items-center g-4">

            <div class="col-lg-7">

                <span class="hero-label">
                    🍽️ WELCOME TO ONLINE FOOD
                </span>

                <?php if ($isLoggedIn) { ?>

                    <h1>
                        Welcome back,<br>
                        <span><?= htmlspecialchars($customerName) ?>!</span>
                    </h1>

                    <p>
                        Your favourite food is waiting for you.
                        Explore our menu and order your favourite meal online.
                    </p>

                    <a href="products.php" class="btn-home-primary">
                        🛒 Order Food Now →
                    </a>

                    <a href="my_orders.php" class="btn-home-secondary">
                        📦 My Orders
                    </a>

                <?php } else { ?>

                    <h1>
                        Delicious Food,<br>
                        <span>Happy Moments!</span>
                    </h1>

                    <p>
                        Explore delicious food and discover something
                        special for your next meal. Your favourite food
                        is just a click away!
                    </p>

                    <a href="products.php" class="btn-home-primary">
                        🍕 Explore Our Menu →
                    </a>

                    <a href="register.php" class="btn-home-secondary">
                        Create Account
                    </a>

                <?php } ?>

            </div>

            <div class="col-lg-5">

                <div class="hero-food-circle">
                    <span>🍕</span>
                </div>

                <div class="hero-food-caption">
                    ❤️ Made for Food Lovers
                </div>

            </div>

        </div>

    </section>


    <!-- BENEFITS -->

    <section class="home-benefits">

        <div class="row g-3">

            <div class="col-md-4">

                <div class="benefit-card">
                    <div class="benefit-icon">🥗</div>
                    <h5>Delicious Choices</h5>
                    <p>
                        Explore different foods and discover your favourites.
                    </p>
                </div>

            </div>

            <div class="col-md-4">

                <div class="benefit-card">
                    <div class="benefit-icon">🛒</div>
                    <h5>Easy Ordering</h5>
                    <p>
                        Choose your favourite food and order online easily.
                    </p>
                </div>

            </div>

            <div class="col-md-4">

                <div class="benefit-card">
                    <div class="benefit-icon">💛</div>
                    <h5>Made for You</h5>
                    <p>
                        Find tasty food options for your next meal.
                    </p>
                </div>

            </div>

        </div>

    </section>


    <!-- PRODUCTS -->

    <section class="home-section">

        <div class="text-center mb-4">

            <span class="section-label">OUR MENU</span>

            <h2 class="home-section-title">
                Explore Our Delicious Food
            </h2>

            <div class="heading-line"></div>

            <p class="section-description">
                Discover delicious food and choose your favourite.
            </p>

        </div>


        <div class="row g-4">

            <?php

            // Fetch products from database
            $sql = "SELECT * FROM products ORDER BY id DESC";

            $result = mysqli_query($conn, $sql);

            if (!$result) {
                die("Database Error: " . mysqli_error($conn));
            }

            // Correct image folder path
            $imageFolder = dirname(__DIR__) . "/assets/images/";

            if (mysqli_num_rows($result) > 0) {

                while ($row = mysqli_fetch_assoc($result)) {

                    $productName = $row["name"] ?? "";

                    // Get image filename directly from database
                    $imageName = trim($row["image"] ?? "");

                    // Handle old image paths also
                    $imageName = basename(
                        str_replace("\\", "/", $imageName)
                    );

                    $productImage = "";

                    // Check whether image really exists
                    if (
                        $imageName !== "" &&
                        is_file($imageFolder . $imageName)
                    ) {

                        $productImage = "../assets/images/"
                            . rawurlencode($imageName)
                            . "?v="
                            . filemtime($imageFolder . $imageName);

                    }

                    $productPrice = $row["price"] ?? 0;

                    $productStock = (int)($row["stock"] ?? 0);

            ?>

            <div class="col-lg-4 col-md-6 col-sm-6">

                <article class="card home-product-card">

                    <!-- PRODUCT IMAGE -->

                    <?php if ($productImage !== "") { ?>

                        <div class="product-image-wrapper">

                            <img
                                src="<?= htmlspecialchars($productImage) ?>"
                                class="product-image"
                                alt="<?= htmlspecialchars($productName) ?>"
                            >

                            <span class="product-badge">
                                ✨ Fresh & Delicious
                            </span>

                        </div>

                    <?php } else { ?>

                        <div class="image-placeholder">

                            <span>🍽️</span>

                            <p class="mb-0">
                                Image not available
                            </p>

                        </div>

                    <?php } ?>


                    <!-- PRODUCT DETAILS -->

                    <div class="card-body d-flex flex-column">

                        <h3 class="product-title">
                            <?= htmlspecialchars($productName) ?>
                        </h3>

                        <p class="product-description">
                            Enjoy delicious food prepared for your taste.
                        </p>

                        <div class="product-price-box">

                            <span class="price-label">
                                Price
                            </span>

                            <span class="product-price">
                                ₹<?= htmlspecialchars((string)$productPrice) ?>
                            </span>

                        </div>


                        <!-- STOCK STATUS -->

                        <?php if ($productStock > 0) { ?>

                            <p class="stock-available">
                                ● Available to Order
                            </p>

                        <?php } else { ?>

                            <p class="stock-unavailable">
                                ● Currently Out of Stock
                            </p>

                        <?php } ?>


                        <!-- ORDER BUTTON -->

                        <div class="mt-auto">

                            <?php if ($productStock > 0) { ?>

                                <?php if ($isLoggedIn) { ?>

                                    <a
                                        href="checkout.php?product_id=<?= (int)$row["id"] ?>"
                                        class="btn-order-home">

                                        🛒 Order Now →

                                    </a>

                                <?php } else { ?>

                                    <a
                                        href="login.php"
                                        class="btn-order-home">

                                        🔐 Login to Order →

                                    </a>

                                <?php } ?>

                            <?php } else { ?>

                                <button
                                    type="button"
                                    class="btn-disabled-home"
                                    disabled>

                                    Out of Stock

                                </button>

                            <?php } ?>

                        </div>

                    </div>

                </article>

            </div>

            <?php

                }

            } else {

            ?>

                <div class="col-12">

                    <div class="empty-products-home">

                        <div style="font-size:45px;">🍽️</div>

                        <h4>No Products Available</h4>

                        <p>Please check again later.</p>

                    </div>

                </div>

            <?php

            }

            ?>

        </div>


        <div class="text-center mt-5">

            <a href="products.php" class="btn-view-all-home">
                View All Products →
            </a>

        </div>

    </section>


    <!-- PROMOTIONAL BANNER -->

    <section class="home-promo">

        <div class="row align-items-center">

            <div class="col-md-8">

                <h3>
                    😋 Your Next Favourite Meal Awaits!
                </h3>

                <p>
                    Browse our food menu and find something delicious
                    for your next meal.
                </p>

                <a href="products.php" class="btn-promo-home">
                    Explore Menu →
                </a>

            </div>

            <div class="col-md-4">

                <div class="home-promo-icon">
                    🍔 🍰
                </div>

            </div>

        </div>

    </section>


    <!-- ACCOUNT AND CONTACT -->

    <section class="home-section">

        <div class="row g-4">

            <?php if ($isLoggedIn) { ?>

                <div class="col-md-6">

                    <div class="info-card-home">

                        <div class="info-icon-home">👤</div>

                        <h3>My Account</h3>

                        <p>
                            Welcome,
                            <?= htmlspecialchars($customerName) ?>!
                            View your orders and manage your food ordering
                            activity.
                        </p>

                        <a href="my_orders.php" class="btn-info-home">
                            View My Orders →
                        </a>

                    </div>

                </div>

            <?php } else { ?>

                <div class="col-md-6">

                    <div class="info-card-home">

                        <div class="info-icon-home">👋</div>

                        <h3>Join Our Food Family</h3>

                        <p>
                            Create your account to get started with
                            ordering your favourite food online.
                        </p>

                        <a href="register.php" class="btn-info-home">
                            Register Now →
                        </a>

                    </div>

                </div>

            <?php } ?>


            <div class="col-md-6">

                <div class="info-card-home">

                    <div class="info-icon-home">💬</div>

                    <h3>Need Help?</h3>

                    <p>
                        Have a question about our products or your order?
                        Visit our contact page and send us your message.
                    </p>

                    <a href="contact.php" class="btn-info-home">
                        Contact Us →
                    </a>

                </div>

            </div>

        </div>

    </section>


</div>

</main>


<?php include "footer.php"; ?>