<?php

require_once "../config/db.php";

$sql = "SELECT id, name, contact, email, address, created_at
        FROM customer
        ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Customers Report Error: " . mysqli_error($conn));
}

include "../includes/header.php";
?>

<div class="container-fluid mt-4">

    <div class="card shadow-sm">

        <div class="card-header bg-info text-white">
            <h3 class="mb-0">Customers Report</h3>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="table-dark">
                        <tr>
                            <th>Customer ID</th>
                            <th>Name</th>
                            <th>Contact</th>
                            <th>Email</th>
                            <th>Address</th>
                            <th>Created At</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (mysqli_num_rows($result) > 0) { ?>

                        <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                            <tr>

                                <td>
                                    <?php echo $row['id']; ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['name']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['contact'] ?? ''); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['email'] ?? ''); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['address'] ?? ''); ?>
                                </td>

                                <td>
                                    <?php echo $row['created_at'] ?? ''; ?>
                                </td>

                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td colspan="6" class="text-center">
                                No Customers Found
                            </td>
                        </tr>

                    <?php } ?>

                    </tbody>

                </table>

            </div>

            <a href="index.php" class="btn btn-secondary">
                Back to Reports
            </a>

        </div>

    </div>

</div>

<?php include "../includes/footer.php"; ?>