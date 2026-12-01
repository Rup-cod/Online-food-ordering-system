<?php

require_once "../config/db.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = "";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location: index.php");
    exit;
}

/* FETCH ORDER */

$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM orders WHERE order_id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$order = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$order) {
    die("Order not found!");
}

/* AVAILABLE STATUS */

$statuses = [
    "Pending",
    "Confirmed",
    "Preparing",
    "Out for Delivery",
    "Delivered",
    "Cancelled"
];

/* UPDATE ORDER STATUS */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $status = trim($_POST['status'] ?? "");

    if (!in_array($status, $statuses, true)) {

        $error = "Please select a valid order status.";

    } else {

        $update = mysqli_prepare(
            $conn,
            "UPDATE orders SET status = ? WHERE order_id = ?"
        );

        mysqli_stmt_bind_param(
            $update,
            "si",
            $status,
            $id
        );

        if (mysqli_stmt_execute($update)) {

            mysqli_stmt_close($update);

            header("Location: index.php?success=status_updated");
            exit;

        } else {

            $error = "Database Error: " . mysqli_stmt_error($update);

            mysqli_stmt_close($update);
        }

        $order['status'] = $status;
    }
}

/* ADMIN HEADER */

include "../includes/header.php";

?>

<style>

.update-order-page {
    padding: 30px 0;
}

.update-order-card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.08);
}

.update-order-card .card-header {
    background: #ffffff;
    padding: 20px;
    border-bottom: 1px solid #eeeeee;
}

.update-order-card .card-header h3 {
    margin: 0;
    font-weight: 600;
}

.order-info {
    background: #f8f9fa;
    padding: 18px;
    border-radius: 8px;
    margin-bottom: 25px;
}

.order-info p {
    margin-bottom: 10px;
}

.order-info p:last-child {
    margin-bottom: 0;
}

.form-label {
    font-weight: 600;
}

</style>


<div class="container-fluid update-order-page">

    <div class="row justify-content-center">

        <div class="col-lg-8 col-md-10">

            <div class="card update-order-card">

                <div class="card-header">

                    <h3>
                        <i class="fas fa-edit"></i>
                        Update Order Status
                    </h3>

                </div>


                <div class="card-body p-4">

                    <?php if ($error !== "") { ?>

                        <div class="alert alert-danger">
                            <?php echo htmlspecialchars($error); ?>
                        </div>

                    <?php } ?>


                    <!-- ORDER INFORMATION -->

                    <div class="order-info">

                        <p>
                            <strong>Order ID:</strong>

                            #<?php echo (int)$order['order_id']; ?>
                        </p>


                        <p>
                            <strong>Current Status:</strong>

                            <span class="badge bg-primary">

                                <?php echo htmlspecialchars($order['status']); ?>

                            </span>
                        </p>

                    </div>


                    <!-- UPDATE FORM -->

                    <form method="POST">

                        <div class="mb-4">

                            <label class="form-label">
                                Select Order Status
                            </label>


                            <select
                                name="status"
                                class="form-select"
                                required
                            >

                                <?php foreach ($statuses as $status) { ?>

                                    <option
                                        value="<?php echo htmlspecialchars($status); ?>"
                                        <?php echo ($order['status'] === $status) ? "selected" : ""; ?>
                                    >

                                        <?php echo htmlspecialchars($status); ?>

                                    </option>

                                <?php } ?>

                            </select>

                        </div>


                        <!-- BUTTONS -->

                        <button
                            type="submit"
                            class="btn btn-success"
                        >

                            <i class="fas fa-save"></i>
                            Update Status

                        </button>


                        <a
                            href="index.php"
                            class="btn btn-secondary"
                        >

                            <i class="fas fa-arrow-left"></i>
                            Back

                        </a>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>


<?php include "../includes/footer.php"; ?>