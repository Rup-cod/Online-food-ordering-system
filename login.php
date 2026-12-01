<<?php

include "config/db.php";

session_start();

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM admin
            WHERE username='$username'
            AND password='$password'";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {

        $_SESSION['username'] = $username;

        header("Location: dashboard.php");
        exit;

    } else {

        echo "Invalid Username or Password";

    }
}

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container">

<div class="row justify-content-center mt-5">

<div class="col-md-4">

<div class="card p-4">

<h3 class="text-center mb-4">
Admin Login
</h3>

<form method="POST">

    <input 
        class="form-control mb-3"
        type="text"
        name="username"
        placeholder="Username"
        required
    >

    <input 
        class="form-control mb-3"
        type="password"
        name="password"
        placeholder="Password"
        required
    >

    <button 
        class="btn btn-primary w-100"
        type="submit"
        name="login">
        Login
    </button>

</form>

</div>

</div>

</div>

</div>

</body>
</html>