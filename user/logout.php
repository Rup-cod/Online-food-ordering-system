<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Session ka data clear karna
$_SESSION = array();

// Session destroy karna
session_destroy();

// Logout ke baad Home Page open hoga
header("Location: /onlinefood/user/index.php");
exit;

?>