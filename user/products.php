<?php

require_once "../config/db.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "header.php";


/* IMAGE FOLDER PATH */

$imageFolder = dirname(__DIR__) . "/assets/images/";

$imageUrlFolder = "../assets/images/";


/* FETCH PRODUCTS */

$sql = "SELECT * FROM products ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

?>

<style>

.products-page {
    padding-top: 45px;
    padding-bottom: 60px;
}

.products-hero {
    background: linear-gradient(135deg, #fff0e5, #ffe1d0);
    border-radius: 22px;
    padding: 50px 20px;
    text-align: center;
    margin-bottom: 45px;
}

.hero-emoji {
    font-size: 42px;
}

.products-hero h1 {
    font-size: 36px;
    font-weight: 800;
    color: #4a2515;
    margin: 15px 0;
}

.products-hero p {
    color: #79533f;
}

.products-heading {
    font-weight: 800;
    color: #382015;
}

.products-heading-line {
    width: 75px;
    height: 4px;
    background: #ff7628;
    border-radius: 10px;
    margin: 12px auto;
}

.products-subtitle {
    color: #777;
}

.product-card {
    border: none;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    transition: 0.3s;
}

.product-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.14);
}

.product-image-wrapper {
    height: 230px;
    position: relative;
    overflow: hidden;
    background: #fff0e5;
}

.product-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.product-image-label {
    position: absolute;
    bottom: 12px;
    left: 12px;
    background: white;
    padding: 7px 13px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

.product-title {
    font-size: 21px;
    font-weight: 700;
    color: #382015;
    margin-bottom: 15px;
}

.product-price-box {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px;
    background: #fff5ee;
    border-radius: 10px;
    margin-bottom: 15px;
}

.product-price-label {
    color: #777;
    font-weight: 600;
}

.product-price {
    font-size: 21px;
    color: #ed6820;
    font-weight: 800;
}

.product-stock {
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 18px;
}

.stock-available {
    color: #198754;
}

.stock-unavailable {
    color: #dc3545;
}

.stock-dot {
    display: inline-block;
    width: 9px;
    height: 9px;
    border-radius: 50%;
    background: currentColor;
    margin-right: 5px;
}

.btn-product-order,
.btn-product-disabled {
    display: block;
    width: 100%;
    text-align: center;
    padding: 12px;
    border-radius: 10px;
    font-weight: 700;
    text-decoration: none;
    border: none;
}

.btn-product-order {
    background: #ff7628;
    color: white;
}

.btn-product-order:hover {
    background: #e65e12;
    color: white;
}

.btn-product-disabled {
    background: #ddd;
    color: #777;
    cursor: not-allowed;
}

.no-products-box {
    text-align: center;
    padding: 55px 20px;
    background: #fff7f1;
    border-radius: 18px;
}

.no-products-icon {
    font-size: 55px;
}

@media(max-width:576px) {

    .products-hero h1 {
        font-size: 27px;
    }

    .product-image-wrapper {
        height: 190px;
    }

}

</style>


<!-- MAIN PRODUCTS PAGE -->

<div class="container products-page">


    <!-- PAGE HERO -->

    <div class="products-hero">

        <span class="hero-emoji">🍕 🍔 🍰</span>

        <h1>Our Delicious Products</h1>

        <p>
            Choose your favourite food and enjoy every bite!
        </p>

    </div>


    <!-- SECTION HEADING -->

    <div class="text-center mb-4">

        <h2 class="products-heading">
            Explore Our Menu
        </h2>

        <div class="products-heading-line"></div>

        <p class="products-subtitle">
            Fresh food, delicious taste and great choices for you.
        </p>

    </div>


    <!-- PRODUCTS LIST -->

    <div class="row g-4">

        <?php

        if ($result && mysqli_num_rows($result) > 0) {

            while ($row = mysqli_fetch_assoc($result)) {

                $productId = (int)$row["id"];

                $productName = htmlspecialchars(
                    $row["name"] ?? "",
                    ENT_QUOTES,
                    "UTF-8"
                );

                $price = number_format(
                    (float)$row["price"],
                    2
                );

                $stock = (int)$row["stock"];


                /* PRODUCT IMAGE */

                $imageName = trim($row["image"] ?? "");

                $imageName = basename(
                    str_replace("\\", "/", $imageName)
                );

                $imagePath = $imageUrlFolder . "paneer-pizza.jpg";

                $imageDiskPath = $imageFolder . $imageName;


                if (
                    $imageName !== "" &&
                    is_file($imageDiskPath)
                ) {

                    $imagePath = $imageUrlFolder .
                        rawurlencode($imageName) .
                        "?v=" . filemtime($imageDiskPath);

                }

        ?>


        <!-- SINGLE PRODUCT CARD -->

        <div class="col-lg-4 col-md-6 col-sm-6">

            <div class="card product-card h-100">


                <!-- PRODUCT IMAGE -->

                <div class="product-image-wrapper">

                    <img
                        src="<?= htmlspecialchars($imagePath, ENT_QUOTES, 'UTF-8') ?>"
                        alt="<?= $productName ?>"
                        class="product-image"
                        onerror="this.onerror=null; this.src='../assets/images/paneer-pizza.jpg';"
                    >

                    <span class="product-image-label">
                        🍽️ Delicious Food
                    </span>

                </div>


                <!-- PRODUCT DETAILS -->

                <div class="card-body d-flex flex-column">

                    <h3 class="product-title">
                        <?= $productName ?>
                    </h3>


                    <!-- PRICE -->

                    <div class="product-price-box">

                        <span class="product-price-label">
                            Price
                        </span>

                        <span class="product-price">
                            ₹<?= $price ?>
                        </span>

                    </div>


                    <!-- STOCK STATUS -->

                    <?php if ($stock > 0) { ?>

                        <div class="product-stock stock-available">

                            <span class="stock-dot"></span>

                            Available to Order

                        </div>

                    <?php } else { ?>

                        <div class="product-stock stock-unavailable">

                            <span class="stock-dot"></span>

                            Currently Out of Stock

                        </div>

                    <?php } ?>


                    <!-- ORDER BUTTON -->

                    <div class="mt-auto">

                        <?php if ($stock > 0) { ?>

                            <a
                                href="checkout.php?product_id=<?= $productId ?>"
                                class="btn-product-order">

                                🛒 Order Now

                            </a>

                        <?php } else { ?>

                            <button
                                type="button"
                                class="btn-product-disabled"
                                disabled>

                                Out of Stock

                            </button>

                        <?php } ?>

                    </div>

                </div>

            </div>

        </div>


        <?php

            }

        } else {

        ?>


        <!-- NO PRODUCTS -->

        <div class="col-12">

            <div class="no-products-box">

                <div class="no-products-icon">
                    🍽️
                </div>

                <h4>No Products Available</h4>

                <p>
                    Sorry, no food products are available right now.
                    Please check again later.
                </p>

            </div>

        </div>


        <?php

        }

        ?>

    </div>

</div>


<?php include "footer.php"; ?>