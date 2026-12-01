<?php
 require_once "../config/db.php";
$id=(int)$_GET["id"];
 mysqli_query($conn,"DELETE FROM customer WHERE id=$id");
header("Location:index.php"); 
exit;
?>