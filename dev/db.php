<?php

//connection variables
  $serverName = "localhost";
  $userName = "root";
  $password = "";
  $dbName = "guitar_db";
  $options = [
    PDO::ATTR_EMULATE_PREPARES => false,
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  ];

  // open PDO connection
  try{
    $connection = new PDO("mysql:host=$serverName; dbname=$dbName", $userName, $password, $options);
    // echo "DEBUG: connection success";

  }catch(PDOException $e){
    echo "DEBUG: connection failed: " . $e->getMessage();
  }
  
?>