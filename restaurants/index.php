<?php

require_once "../config/db.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Success Message
$success = $_SESSION["success"] ?? "";
unset($_SESSION["success"]);

// Error Message
$error = $_SESSION["error"] ?? "";
unset($_SESSION["error"]);

// Fetch Restaurants
$sql = "SELECT * FROM restaurants ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Database Error: " . mysqli_error($conn));
}

// Header
include "../includes/header.php";

?>

<div class="col-md-9 col-lg-10">

    <div class="card mt-3">

        <!-- Card Header -->

        <div class="card-header">

            <h3 class="mb-0">Restaurant Management</h3>

        </div>


        <div class="card-body">

            <!-- SUCCESS MESSAGE -->

            <?php if ($success !== "") { ?>

                <div class="alert alert-success alert-dismissible fade show">

                    <strong>Success!</strong>

                    <?= htmlspecialchars($success, ENT_QUOTES, "UTF-8") ?>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                    </button>

                </div>

            <?php } ?>


            <!-- ERROR MESSAGE -->

            <?php if ($error !== "") { ?>

                <div class="alert alert-danger alert-dismissible fade show">

                    <strong>Error!</strong>

                    <?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                    </button>

                </div>

            <?php } ?>


            <!-- ADD RESTAURANT BUTTON -->

            <a href="add.php" class="btn btn-success mb-3">

                + Add Restaurant

            </a>


            <!-- RESTAURANT TABLE -->

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark">

                        <tr>

                            <th>ID</th>

                            <th>Image</th>

                            <th>Restaurant Name</th>

                            <th>Phone</th>

                            <th>Email</th>

                            <th>Address</th>

                            <th>Created At</th>

                            <th>Action</th>

                        </tr>

                    </thead>


                    <tbody>

                    <?php if (mysqli_num_rows($result) > 0) { ?>

                        <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                            <tr>

                                <!-- ID -->

                                <td>
                                    <?= (int)$row["id"] ?>
                                </td>


                                <!-- IMAGE -->

                                <td>

                                    <?php

                                    $image = $row["image"] ?? "";

                                    $imagePath = "../assets/images/" . $image;

                                    ?>

                                    <?php if ($image !== "" && file_exists(__DIR__ . "/../assets/images/" . $image)) { ?>

                                        <img
                                            src="../assets/images/<?= htmlspecialchars(rawurlencode($image), ENT_QUOTES, "UTF-8") ?>"
                                            alt="Restaurant Image"
                                            style="width:70px;height:60px;object-fit:cover;border-radius:8px;">

                                    <?php } else { ?>

                                        <span class="text-muted">
                                            No Image
                                        </span>

                                    <?php } ?>

                                </td>


                                <!-- NAME -->

                                <td>
                                    <?= htmlspecialchars($row["name"], ENT_QUOTES, "UTF-8") ?>
                                </td>


                                <!-- PHONE -->

                                <td>
                                    <?= htmlspecialchars($row["phone"], ENT_QUOTES, "UTF-8") ?>
                                </td>


                                <!-- EMAIL -->

                                <td>
                                    <?= htmlspecialchars($row["email"], ENT_QUOTES, "UTF-8") ?>
                                </td>


                                <!-- ADDRESS -->

                                <td>
                                    <?= htmlspecialchars($row["address"], ENT_QUOTES, "UTF-8") ?>
                                </td>


                                <!-- CREATED DATE -->

                                <td>
                                    <?= htmlspecialchars($row["created_at"] ?? "", ENT_QUOTES, "UTF-8") ?>
                                </td>


                                <!-- ACTION -->

                                <td style="min-width:130px;">

                                    <a
                                        href="edit.php?id=<?= (int)$row["id"] ?>"
                                        class="btn btn-primary btn-sm mb-1">

                                        Edit

                                    </a>


                                    <a
                                        href="delete.php?id=<?= (int)$row["id"] ?>"
                                        class="btn btn-danger btn-sm mb-1"
                                        onclick="return confirm('Are you sure you want to delete this restaurant?');">

                                        Delete

                                    </a>

                                </td>

                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>

                            <td colspan="8" class="text-center">

                                <h5 class="text-muted mb-0">

                                    No Restaurants Found.

                                </h5>

                            </td>

                        </tr>

                    <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

</div>
</div>


<?php

mysqli_free_result($result);

include "../includes/footer.php";

?>