<?php
  session_start(); // Start The Session

  session_unset(); // Clear The Session Data
  session_destroy(); // Destroy The Session

  // Clear the session cookie (just in case)
  if (ini_get("session.use_cookies")) {
    setcookie(session_name(), '', time() - 42000, '/');
  }

  header("Location: index.php"); // Redirect User To Login Page
  exit();