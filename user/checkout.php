<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../config/db.php";


// =====================================
// 1. CHECK CUSTOMER LOGIN
// =====================================

if (!isset($_SESSION["customer_id"])) {

    header("Location: login.php");
    exit;

}

$customer_id = (int)$_SESSION["customer_id"];


// =====================================
// 2. GET PRODUCT ID
// =====================================

$product_id = 0;

if (isset($_POST["product_id"])) {

    $product_id = (int)$_POST["product_id"];

} elseif (isset($_GET["product_id"])) {

    $product_id = (int)$_GET["product_id"];

}

if ($product_id <= 0) {

    die("Product not selected!");

}


// =====================================
// 3. FETCH PRODUCT DETAILS
// =====================================

$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM products WHERE id = ?"
);

if (!$stmt) {
    die("Product Query Error!");
}

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $product_id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$product = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);


if (!$product) {

    die("Product not found!");

}


// =====================================
// 4. MESSAGES
// =====================================

$message = "";

$message_type = "";


// =====================================
// 5. PLACE ORDER
// =====================================

if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["place_order"])
) {

    $quantity_input = trim($_POST["quantity"] ?? "");


    // Validate Quantity

    if (
        $quantity_input === "" ||
        !ctype_digit($quantity_input) ||
        (int)$quantity_input < 1
    ) {

        $message = "Please enter a valid quantity.";

        $message_type = "danger";

    }

    else {

        $quantity = (int)$quantity_input;

        $price = (float)$product["price"];

        $total_amount = $price * $quantity;

        $order_date = date("Y-m-d");

        $status = "Pending";


        // =====================================
        // START DATABASE TRANSACTION
        // =====================================

        mysqli_begin_transaction($conn);


        try {

            // Check and reduce stock safely

            $update_stmt = mysqli_prepare(
                $conn,
                "UPDATE products
                 SET stock = stock - ?
                 WHERE id = ? AND stock >= ?"
            );

            if (!$update_stmt) {
                throw new Exception("Stock Query Error!");
            }

            mysqli_stmt_bind_param(
                $update_stmt,
                "iii",
                $quantity,
                $product_id,
                $quantity
            );

            mysqli_stmt_execute($update_stmt);

            $stock_updated = mysqli_stmt_affected_rows($update_stmt);

            mysqli_stmt_close($update_stmt);


            if ($stock_updated !== 1) {

                throw new Exception(
                    "Requested quantity is not available. Please try again."
                );

            }


            // =====================================
            // INSERT ORDER
            // =====================================

            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO orders
                (
                    user_id,
                    product_id,
                    quantity,
                    order_date,
                    price,
                    total_amount,
                    status
                )
                VALUES (?, ?, ?, ?, ?, ?, ?)"
            );

            if (!$stmt) {
                throw new Exception("Order Query Error!");
            }

            mysqli_stmt_bind_param(
                $stmt,
                "iiisdds",
                $customer_id,
                $product_id,
                $quantity,
                $order_date,
                $price,
                $total_amount,
                $status
            );


            if (!mysqli_stmt_execute($stmt)) {

                throw new Exception("Order could not be placed!");

            }

            mysqli_stmt_close($stmt);


            // =====================================
            // COMMIT ORDER
            // =====================================

            mysqli_commit($conn);


            // Redirect to My Orders

            header("Location: my_orders.php");
            exit;


        } catch (Exception $e) {

            mysqli_rollback($conn);

            $message = $e->getMessage();

            $message_type = "danger";

        }

    }

}


// =====================================
// 6. PRODUCT IMAGE
// =====================================

$image_name = basename($product["image"] ?? "");

$image_path = "../assets/images/" . rawurlencode($image_name);


// =====================================
// 7. QUANTITY VALUE
// =====================================

$display_quantity = $_POST["quantity"] ?? "1";

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Checkout | Online Food Ordering System</title>


    <!-- Bootstrap CSS -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">


    <style>

        /* =====================================
           BODY
        ===================================== */

        body {

            margin: 0;

            padding: 0;

            background: #fffaf5;

            font-family: Arial, sans-serif;

            color: #333;

        }


        /* =====================================
           CHECKOUT MAIN CONTAINER
        ===================================== */

        .checkout-container {

            max-width: 750px;

            margin: 55px auto;

            padding: 20px;

        }


        /* =====================================
           CHECKOUT HEADING
        ===================================== */

        .checkout-heading {

            text-align: center;

            font-size: 38px;

            font-weight: 800;

            color: #542018;

            margin-bottom: 12px;

            letter-spacing: 1px;

        }


        .checkout-subtitle {

            text-align: center;

            color: #777;

            font-size: 16px;

            margin-bottom: 30px;

        }


        /* =====================================
           CHECKOUT CARD
        ===================================== */

        .checkout-card {

            background: #ffffff;

            padding: 35px;

            border-radius: 18px;

            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.09);

            border: 1px solid #eee;

        }


        /* =====================================
           PRODUCT IMAGE
        ===================================== */

        .product-image {

            display: block;

            width: 100%;

            max-width: 350px;

            height: 240px;

            object-fit: contain;

            margin: 0 auto 25px;

            border-radius: 12px;

            background: #fffaf5;

        }


        /* =====================================
           PRODUCT NAME
        ===================================== */

        .product-name {

            font-size: 26px;

            font-weight: 700;

            color: #34221e;

            text-align: center;

            margin-bottom: 15px;

        }


        /* =====================================
           PRODUCT PRICE
        ===================================== */

        .product-price {

            text-align: center;

            font-size: 25px;

            font-weight: 800;

            color: #218838;

            margin-bottom: 25px;

        }


        /* =====================================
           FORM LABEL
        ===================================== */

        .form-label {

            font-size: 16px;

            font-weight: 700;

            color: #444;

            margin-bottom: 10px;

        }


        /* =====================================
           QUANTITY INPUT
        ===================================== */

        .quantity-input {

            height: 48px;

            border-radius: 9px;

            border: 1px solid #ddd;

            font-size: 16px;

            padding: 10px 15px;

        }


        .quantity-input:focus {

            border-color: #218838;

            box-shadow: 0 0 5px rgba(33, 136, 56, 0.2);

        }


        /* =====================================
           PLACE ORDER BUTTON
        ===================================== */

        .btn-order {

            width: 100%;

            padding: 14px;

            background: #218838;

            color: white;

            border: none;

            border-radius: 9px;

            font-size: 17px;

            font-weight: 700;

            margin-top: 10px;

            transition: 0.3s;

        }


        .btn-order:hover {

            background: #17692a;

            color: white;

        }


        /* =====================================
           BACK BUTTON
        ===================================== */

        .btn-back {

            display: block;

            width: 100%;

            padding: 13px;

            background: #343a40;

            color: white;

            border-radius: 9px;

            text-align: center;

            text-decoration: none;

            font-size: 16px;

            font-weight: 600;

            margin-top: 12px;

            transition: 0.3s;

        }


        .btn-back:hover {

            background: #212529;

            color: white;

        }


        /* =====================================
           ERROR MESSAGE
        ===================================== */

        .alert {

            border-radius: 9px;

            margin-bottom: 20px;

        }


        /* =====================================
           RESPONSIVE DESIGN
        ===================================== */

        @media (max-width: 576px) {

            .checkout-container {

                margin: 25px auto;

                padding: 15px;

            }

            .checkout-heading {

                font-size: 30px;

            }

            .checkout-card {

                padding: 22px;

            }

            .product-image {

                height: 200px;

            }

            .product-name {

                font-size: 22px;

            }

        }

    </style>

</head>


<body>


<!-- =====================================
     CHECKOUT SECTION
===================================== -->

<div class="container checkout-container">


    <!-- MAIN HEADING -->

    <h1 class="checkout-heading">

        CHECKOUT

    </h1>


    <p class="checkout-subtitle">

        Review your food and confirm your order.

    </p>


    <!-- CHECKOUT CARD -->

    <div class="checkout-card">


        <!-- ERROR MESSAGE -->

        <?php if ($message != "") { ?>

            <div class="alert alert-<?php echo htmlspecialchars($message_type); ?>">

                <?php echo htmlspecialchars($message); ?>

            </div>

        <?php } ?>


        <!-- PRODUCT IMAGE -->

        <?php if (!empty($image_name)) { ?>

            <img

                src="<?php echo htmlspecialchars($image_path); ?>"

                alt="<?php echo htmlspecialchars($product["name"]); ?>"

                class="product-image"

                onerror="this.style.display='none';"

            >

        <?php } ?>


        <!-- PRODUCT NAME -->

        <h3 class="product-name">

            <?php echo htmlspecialchars($product["name"]); ?>

        </h3>


        <!-- PRODUCT PRICE -->

        <div class="product-price">

            ₹<?php echo number_format((float)$product["price"], 2); ?>

        </div>


        <hr>


        <!-- =====================================
             CHECKOUT FORM
        ===================================== -->

        <form

            method="POST"

            action="checkout.php?product_id=<?php echo $product_id; ?>"

        >


            <input

                type="hidden"

                name="product_id"

                value="<?php echo $product_id; ?>"

            >


            <input

                type="hidden"

                name="place_order"

                value="1"

            >


            <!-- QUANTITY -->

            <div class="mb-4">

                <label

                    for="quantity"

                    class="form-label"

                >

                    Select Quantity

                </label>


                <input

                    type="number"

                    id="quantity"

                    name="quantity"

                    class="form-control quantity-input"

                    value="<?php echo htmlspecialchars($display_quantity); ?>"

                    min="1"

                    required

                >

            </div>


            <!-- PLACE ORDER BUTTON -->

            <button

                type="submit"

                class="btn-order"

                <?php echo ((int)$product["stock"] < 1) ? "disabled" : ""; ?>

            >

                Place Order

            </button>


            <!-- BACK BUTTON -->

            <a

                href="products.php"

                class="btn-back"

            >

                ← Back to Products

            </a>


        </form>


    </div>


</div>


</body>

</html>