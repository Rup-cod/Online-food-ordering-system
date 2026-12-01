<?php 

require_once "../config/db.php";

include "../includes/header.php";

$result=mysqli_query($conn,"SELECT * FROM categories ORDER BY id DESC");


?>

<div class="d-flex justify-content-between mb-3">

    <h2>Categories</h2>

    <a href="add.php"
       class="btn btn-primary">

        Add Category

    </a>

</div>
<table class="table table-bordered table-striped">

    <thead>

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Action</th>
        </tr>

    </thead>

    <tbody>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>

        <tr>

            <td>
                <?php echo $row['id']; ?>
            </td>

            <td>
                <?php echo $row['name']; ?>
            </td>

            <td>

                <a href="edit.php?id=<?php echo $row['id']; ?>"
                   class="btn btn-sm btn-warning">

                    Edit

                </a>

                <a href="delete.php?id=<?php echo $row['id']; ?>"
                   class="btn btn-sm btn-danger"
                   onclick="return confirm('Delete this category?');">

                    Delete

                </a>

            </td>

        </tr>

        <?php } ?>

    </tbody>

</table>

<?php
include "../includes/footer.php";
?>