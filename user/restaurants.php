<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* =====================================
   DATABASE CONNECTION
===================================== */

require_once "../config/db.php";


/* =====================================
   FETCH RESTAURANTS FROM DATABASE
===================================== */

$restaurants = [];

$sql = "SELECT * FROM restaurants ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

if ($result) {

    while ($row = mysqli_fetch_assoc($result)) {

        $restaurants[] = $row;

    }

}


/* =====================================
   RESTAURANT IMAGE PATH
===================================== */

function getRestaurantImage($image)
{

    $image = trim($image ?? "");

    if ($image === "") {
        return "";
    }

    // External image URL
    if (
        strpos($image, "http://") === 0 ||
        strpos($image, "https://") === 0
    ) {
        return $image;
    }

    $rootPath = dirname(__DIR__);

    $fileName = basename($image);

    $possiblePaths = [

        $rootPath . "/" . $image,

        $rootPath . "/uploads/restaurants/" . $fileName,

        $rootPath . "/uploads/" . $fileName,

        $rootPath . "/assets/images/" . $fileName

    ];

    foreach ($possiblePaths as $path) {

        if (is_file($path)) {

            $relativePath = str_replace(
                "\\",
                "/",
                substr($path, strlen($rootPath) + 1)
            );

            $parts = explode("/", $relativePath);

            $encodedParts = array_map("rawurlencode", $parts);

            return "/onlinefood/" . implode("/", $encodedParts);

        }

    }

    return "";

}


// Header
include "header.php";

?>

<style>

/* Main Page */

.restaurants-page {
    background: #fffaf6;
    min-height: 100vh;
    padding-bottom: 50px;
}


/* Hero Section */

.restaurant-hero {
    background: linear-gradient(135deg, #ff7043, #e84315);
    color: white;
    padding: 65px 20px;
    text-align: center;
    border-radius: 0 0 35px 35px;
    margin-bottom: 45px;
}

.restaurant-hero h1 {
    font-size: 42px;
    font-weight: 800;
    margin-bottom: 15px;
}

.restaurant-hero p {
    font-size: 17px;
    margin-bottom: 0;
}


/* Section Heading */

.restaurant-heading {
    text-align: center;
    margin-bottom: 35px;
}

.restaurant-heading h2 {
    color: #292929;
    font-size: 32px;
    font-weight: 800;
}

.restaurant-heading p {
    color: #777;
    font-size: 15px;
}

.restaurant-heading-line {
    width: 75px;
    height: 4px;
    background: #ff7043;
    border-radius: 10px;
    margin: 12px auto;
}


/* Restaurant Card */

.restaurant-card {
    background: #ffffff;
    border: none;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 5px 22px rgba(0, 0, 0, 0.08);
    height: 100%;
    transition: all 0.3s ease;
}

.restaurant-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
}


/* Restaurant Image */

.restaurant-image-box {
    height: 220px;
    overflow: hidden;
    background: #f3f3f3;
}

.restaurant-image {
    width: 100%;
    height: 220px;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.restaurant-card:hover .restaurant-image {
    transform: scale(1.06);
}


/* Card Content */

.restaurant-card-body {
    padding: 23px;
    display: flex;
    flex-direction: column;
    min-height: 390px;
}

.restaurant-tag {
    display: inline-block;
    background: #fff0e9;
    color: #e64a19;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 12px;
    width: fit-content;
}

.restaurant-title {
    font-size: 22px;
    font-weight: 800;
    color: #292929;
    margin-bottom: 15px;
}

.restaurant-divider {
    border: none;
    border-top: 1px solid #eeeeee;
    margin: 5px 0 18px;
}


/* Restaurant Details */

.restaurant-detail {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 16px;
}

.restaurant-detail-icon {
    width: 36px;
    height: 36px;
    min-width: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fff0e9;
    border-radius: 10px;
    font-size: 17px;
}

.restaurant-detail-text {
    min-width: 0;
    overflow-wrap: anywhere;
}

.restaurant-detail-text strong {
    display: block;
    color: #444;
    font-size: 13px;
    margin-bottom: 3px;
}

.restaurant-detail-text span {
    color: #777;
    font-size: 14px;
}


/* View Products Button */

.btn-view-restaurant {
    display: block;
    width: 100%;
    text-align: center;
    background: linear-gradient(135deg, #ff7043, #e84315);
    color: #ffffff;
    border: none;
    padding: 12px 15px;
    border-radius: 10px;
    text-decoration: none;
    font-size: 15px;
    font-weight: 700;
    margin-top: auto;
    transition: all 0.3s ease;
}

.btn-view-restaurant:hover {
    background: #c93612;
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 5px 12px rgba(232, 67, 21, 0.25);
}


/* Empty Message */

.no-restaurants {
    background: #ffffff;
    padding: 45px 20px;
    border-radius: 16px;
    text-align: center;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
}

.no-restaurants h3 {
    color: #333;
    font-weight: 800;
}

.no-restaurants p {
    color: #777;
}


/* Bottom Message */

.restaurant-bottom-message {
    background: #ffffff;
    border-radius: 16px;
    padding: 25px 15px;
    text-align: center;
    margin-top: 35px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
}

.restaurant-bottom-message h4 {
    font-weight: 800;
    color: #333;
}

.restaurant-bottom-message p {
    color: #777;
    margin-bottom: 0;
}


/* Mobile Responsive */

@media (max-width: 768px) {

    .restaurant-hero {
        padding: 45px 15px;
    }

    .restaurant-hero h1 {
        font-size: 30px;
    }

    .restaurant-hero p {
        font-size: 14px;
    }

    .restaurant-heading h2 {
        font-size: 26px;
    }

    .restaurant-image-box,
    .restaurant-image {
        height: 200px;
    }

}

</style>


<main class="restaurants-page">


    <!-- Hero Section -->

    <section class="restaurant-hero">

        <div class="container">

            <h1>🍽️ Our Restaurants</h1>

            <p>
                Discover your favourite restaurants and explore
                delicious food at one place!
            </p>

        </div>

    </section>


    <div class="container">


        <!-- Page Heading -->

        <div class="restaurant-heading">

            <h2>Explore Our Restaurants</h2>

            <div class="restaurant-heading-line"></div>

            <p>
                Choose a restaurant and discover its delicious products.
            </p>

        </div>


        <!-- Restaurant Cards -->

        <div class="row g-4">


            <?php if (!empty($restaurants)) { ?>


                <?php foreach ($restaurants as $restaurant) { ?>


                    <?php

                    // Database Values

                    $id = (int)$restaurant['id'];

                    $name = $restaurant['name']
                        ?? $restaurant['restaurant_name']
                        ?? "Restaurant";

                    $image = $restaurant['image']
                        ?? "";

                    $phone = $restaurant['phone']
                        ?? "";

                    $email = $restaurant['email']
                        ?? "";

                    $address = $restaurant['address']
                        ?? "";

                    $imagePath = getRestaurantImage($image);

                    ?>


                    <div class="col-lg-3 col-md-6 col-sm-6">

                        <div class="restaurant-card">


                            <!-- Restaurant Image -->

                            <div class="restaurant-image-box">

                                <?php if (!empty($imagePath)) { ?>

                                    <img
                                        src="<?php echo htmlspecialchars($imagePath); ?>"
                                        alt="<?php echo htmlspecialchars($name); ?>"
                                        class="restaurant-image"
                                        onerror="this.style.display='none';"
                                    >

                                <?php } else { ?>

                                    <div style="
                                        height:220px;
                                        display:flex;
                                        align-items:center;
                                        justify-content:center;
                                        color:#e64a19;
                                        font-size:50px;
                                    ">
                                        🍽️
                                    </div>

                                <?php } ?>

                            </div>


                            <!-- Restaurant Information -->

                            <div class="restaurant-card-body">


                                <span class="restaurant-tag">
                                    🍴 FOOD & DINING
                                </span>


                                <h3 class="restaurant-title">

                                    <?php
                                    echo htmlspecialchars($name);
                                    ?>

                                </h3>


                                <hr class="restaurant-divider">


                                <!-- Phone -->

                                <div class="restaurant-detail">

                                    <div class="restaurant-detail-icon">
                                        📞
                                    </div>

                                    <div class="restaurant-detail-text">

                                        <strong>Phone Number</strong>

                                        <span>
                                            <?php
                                            echo htmlspecialchars($phone);
                                            ?>
                                        </span>

                                    </div>

                                </div>


                                <!-- Email -->

                                <div class="restaurant-detail">

                                    <div class="restaurant-detail-icon">
                                        ✉️
                                    </div>

                                    <div class="restaurant-detail-text">

                                        <strong>Email Address</strong>

                                        <span>
                                            <?php
                                            echo htmlspecialchars($email);
                                            ?>
                                        </span>

                                    </div>

                                </div>


                                <!-- Address -->

                                <div class="restaurant-detail">

                                    <div class="restaurant-detail-icon">
                                        📍
                                    </div>

                                    <div class="restaurant-detail-text">

                                        <strong>Location</strong>

                                        <span>
                                            <?php
                                            echo htmlspecialchars($address);
                                            ?>
                                        </span>

                                    </div>

                                </div>


                                <!-- View Products Button -->

                                <a
                                    href="restaurant_product.php?id=<?php echo $id; ?>"
                                    class="btn-view-restaurant">

                                    View Products ➜

                                </a>


                            </div>

                        </div>

                    </div>


                <?php } ?>


            <?php } else { ?>


                <!-- No Restaurants -->

                <div class="col-12">

                    <div class="no-restaurants">

                        <h3>😔 No Restaurants Available</h3>

                        <p>
                            Currently no restaurants have been added.
                            Please visit again later!
                        </p>

                    </div>

                </div>


            <?php } ?>


        </div>


        <!-- Bottom Message -->

        <div class="restaurant-bottom-message">

            <h4>😋 Find Your Favourite Food!</h4>

            <p>
                Explore our restaurants and choose delicious food
                for your next meal.
            </p>

        </div>


    </div>

</main>


<?php include "footer.php"; ?>
