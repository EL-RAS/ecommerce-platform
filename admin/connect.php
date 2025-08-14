<?php
  $dsn = "mysql:host=localhost;dbname=shop";
  $user = "root";
  $password = "";
  $options = array (
    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES UTF8",
  );

  try {
    $connect = new PDO($dsn, $user, $password, $options);
    $connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "You are connect with database";
  }
  catch (PDOException $error) {
    echo "You are not connect with data base " . $error->getMessage();
  }