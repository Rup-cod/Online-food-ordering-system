<?php

require_once "../config/db.php";

if (!isset($_GET['id'])) {

    header("Location: index.php");
    exit;

}

$id = (int) $_GET['id'];

$sql = "SELECT * FROM `contact us`
        WHERE contact_id = $id";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {

    echo "Contact message not found.";
    exit;

}

$row = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>
<head>

    <meta charset="UTF-8">

    <title>View Contact Message</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 30px;
        }

        .box {
            width: 600px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            border: 1px solid #ddd;
            padding: 12px;
        }

        td:first-child {
            width: 150px;
            font-weight: bold;
            background: #f2f2f2;
        }

        .back-btn {
            display: inline-block;
            margin-top: 20px;
            background: #333;
            color: white;
            padding: 9px 15px;
            text-decoration: none;
            border-radius: 4px;
        }

    </style>

</head>

<body>

<div class="box">

    <h2>Contact Message Details</h2>

    <table>

        <tr>
            <td>Contact ID</td>
            <td>
                <?php echo $row['contact_id']; ?>
            </td>
        </tr>

        <tr>
            <td>Name</td>
            <td>
                <?php echo htmlspecialchars($row['name']); ?>
            </td>
        </tr>

        <tr>
            <td>Email</td>
            <td>
                <?php echo htmlspecialchars($row['email']); ?>
            </td>
        </tr>

        <tr>
            <td>Message</td>
            <td>
                <?php echo nl2br(htmlspecialchars($row['message'])); ?>
            </td>
        </tr>

        <tr>
            <td>Contact Date</td>
            <td>
                <?php echo $row['contact_date']; ?>
            </td>
        </tr>

    </table>

    <a href="index.php" class="back-btn">
        Back to Contact Us
    </a>

</div>

</body>
</html>