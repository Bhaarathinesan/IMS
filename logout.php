<?php
session_start();

    // Clear session variables
    session_unset();
    
    // Destroy the session
    session_destroy();

    // Clear any stored cookies
    if(isset($_COOKIE["logincookie"])) {
        setcookie("logincookie", NULL, time() - 3600, "/");
    }

    header("Location:login.php");


?>