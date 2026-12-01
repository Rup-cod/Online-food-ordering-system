<?php

require_once "../config/db.php";

if (!isset($_GET['id'])) {

    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];

$sql = "DELETE FROM restaurants WHERE id = $id";

if (mysqli_query($conn, $sql)) {

    header("Location: index.php");
    exit;

} else {

    echo "Error: " . mysqli_error($conn);
}

?>