<?php
require_once "../config/db.php";
include "../includes/header.php";

$sql = "SELECT * FROM categories ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Error: " . mysqli_error($conn));
}
?>

<div class="container-fluid mt-4">

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h3>Categories Report</h3>
        </div>

        <div class="card-body">

            <p>
                Total Categories:
                <strong><?php echo mysqli_num_rows($result); ?></strong>
            </p>

            <div class="table-responsive">
                <table class="table table-bordered table-hover">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Category Name</th>
                            <th>Description</th>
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
                                    <?php echo htmlspecialchars($row['description'] ?? ''); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['created_at'] ?? ''); ?>
                                </td>
                            </tr>
                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td colspan="4" class="text-center">
                                No Categories Found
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