<?php

    ini_set("display_errors", "On");
    error_reporting(E_ALL);
    
    include "admin/connect.php";

    $sessionUser = isset($_SESSION["Username"]) ? $_SESSION["Username"] : "Unknown";

    // Routs 
    $templets = "includes/templates/"; // Templets Dirctory
    $lang = "includes/languages/"; // Languages Dirctory
    $func = "includes/functions/"; // Functions Dirctory
    $css = "layout/css/"; // CSS Dirctory
    $js = "layout/js/"; // JS Dirctory

    // Include The Importent Files
    include $lang . "english.php";
    include $func . "functions.php";
    include $templets . "header.php";
