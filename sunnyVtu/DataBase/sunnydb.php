<?php
  $host ="mysql:host=localhost";
  $username ="LILLYWATT";
  $password1 ="11995500@aA";

  try{
    $sun =new PDO($host, $username, $password1);
    $sun->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $sun->exec("CREATE DATABASE sunnyVtu");
  }
  catch(PDOExceptiop $e){
    echo $e->getMessage();

  }

?>