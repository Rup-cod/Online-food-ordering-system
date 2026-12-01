<?php
if (session_status() === PHP_SESSION_NONE) session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>onlinefood</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/onlinefood/assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="/onlinefood/index.php">Online Food Ordering System</a>
        <a class="btn btn-outline-light btn-sm" href="/onlinefood/logout.php">Logout</a>
    </div>
</nav>
<div class="container-fluid">
<div class="row">
<div class="col-md-2 sidebar p-3">
    <a href="/onlinefood/dashboard.php">Dashboard</a>
    <a href="/onlinefood/categories/index.php">Categories</a>
    <a href="/onlinefood/products/index.php">Products</a>
    <a href="/onlinefood/restaurants/index.php">restaurants</a>

    <a href="/onlinefood/customers/index.php">Customers</a>
    <a href="/onlinefood/orders/index.php">orders</a>
    <a href="/onlinefood/contact_us/index.php">contact_us</a>
    <a href="/onlinefood/Reports/index.php">Reports</a>
</div>
<div class="col-md-10 p-4">
