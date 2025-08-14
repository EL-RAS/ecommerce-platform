<?php
    
    include "connect.php";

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