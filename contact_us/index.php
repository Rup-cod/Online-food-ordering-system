<?php

require_once "../config/db.php";

include "../includes/header.php";

?>

<h2>Contact Us Messages</h2>

<div class="table-responsive">

<table class="table table-bordered table-striped">

    <thead class="table-dark">

        <tr>
            <th>Contact ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Message</th>
            <th>Contact Date</th>
        </tr>

    </thead>

    <tbody>

<?php

$result = mysqli_query(
    $conn,
    "SELECT * FROM `contact us` ORDER BY contact_id DESC"
);

if (!$result) {

    die("Contact Us Query Error: " . mysqli_error($conn));

}

if (mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {

?>

        <tr>

            <td>
                <?php echo $row['contact_id']; ?>
            </td>

            <td>
                <?php echo $row['name']; ?>
            </td>

            <td>
                <?php echo $row['email']; ?>
            </td>

            <td>
                <?php echo $row['message']; ?>
            </td>

            <td>
                <?php echo $row['contact_date']; ?>
            </td>

        </tr>

<?php

    }

} else {

?>

        <tr>

            <td colspan="5" class="text-center">

                No Contact Us Messages Found

            </td>

        </tr>

<?php

}

?>

    </tbody>

</table>

</div>


<?php

include "../includes/footer.php";

?>